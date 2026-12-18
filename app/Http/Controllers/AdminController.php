<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash;

class AdminController extends Controller
{
    public function createUsers(Request $request){
        if($request->isMethod('post')){
            $request->validate([
                'name'=>'required',
                'email'=>'required|email|unique:users',
                'username'=>'required|unique:users',
                'password'=>'required',
                'confirm_password'=>'required|same:password',
                'profile'=>'required|mimes:png,jpg,jpeg'
            ]);
            $file = time().'.'.$request->profile->extension();
            $request->profile->move(public_path('profile'),$file);
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->username = $request->username;
            $user->password = Hash::make($request->password);
            $user->profile_image = 'profile/'.$file;
            $user->save();
            return redirect()->back()->withSuccess('User Added successfully');
        }else{
            return view('admin.add-users');
        }
    }

    public function getUser(){
        $user = User::all();
        return view('admin.users',['user'=>$user]);
    }

    public function deleteUser($id){
        User::where('id',$id)->delete();
        return redirect()->back()->withSuccess('User Deleted Successfully');
    }

    public function editUser(Request $req,$id){
        $user = User::find($id);
        if($req->isMethod('post')){
            $req->validate([
                'name'=>'required',
                'email'=>'required|email',
                'username'=>'required'
            ]);

            $user->name = $req->name;
            $user->email = $req->email;
            $user->username = $req->username;
            if($req->hasFile('profile')){
                $file = time().'.'.$request->profile->extension();
                $request->profile->move(public_path('profile'),$file);
                $user->profile_image = 'profile/'.$file;
            }
            $user->save();
            return redirect()->route('users')->withSuccess('User Updated successfully');
        }else{
            return view('admin.edit-users',['user'=>$user]);
        }
    }
}
