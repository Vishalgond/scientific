<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use Auth;
use Str;
use DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
use App\Mail\ResetMail;

class AuthController extends Controller
{
    public function login(Request $req){
        if($req->isMethod('post')){
            $data = $req->validate([
                'email'=>'required|email',
                'password'=>'required'
            ]);
            if(Auth::attempt($data)){
                $req->session()->regenerate();
                return redirect()->route('dashboard');
            }
            return redirect()->back()->withError('Username and password invalid');            
        }else{
            return view('auth.login');
        }
    }

    public function register(Request $req){
        if($req->isMethod('post')){
            $req->validate([
                'name'=>'required',
                'email'=>'required|email|unique:users',
                'username'=>'required',
                'password'=>'required',
                'c_password'=>'required|same:password'
            ]);
            $user = new User;
            $user->name = $req->name;
            $user->email = $req->email;
            $user->username = $req->username;
            $user->password = $req->password;
            $user->save();
            return redirect()->back()->withSuccess('Your Account created successfully, now you can login for further request');
        }else{
            return view('auth.register');
        }
    }

    public function logout(Request $req){
        auth()->logout();
        return redirect()->route('auth.login');
    }

    public function forgetPassword(Request $req){
        if($req->isMethod('post')){
            $req->validate([
                "email"=>"required|email|exists:users"
            ]);
            $token = Str::random(50);
            DB::table('password_reset_tokens')->insert([
                "email"=>$req->email,
                "token"=>$token,
                "created_at"=>now()
            ]);
            Mail::to($req->email)->send(new ResetMail($token));
            return redirect()->back()->with('success','Reset link send your email.');
        }else{
            return view('auth.forget-password');
        }
    }

    public function resetPassword(Request $req,$authToken){
        if($req->isMethod('post')){
            $req->validate([
                "email"=>'required|email:exists:users',
                "password"=>'required',
                'c_password'=>'required|same:password'
            ]);
            $resetUser = DB::table('password_reset_tokens')->where([
                "email"=>$req->email,
                'token'=>$authToken
            ])->first();
            if(!$resetUser){
                return redirect()->back()->with('error','Invalid User !');
            }
            $user = User::where('email',$req->email)->first();
            $user->password = $req->password;
            $user->save();
            DB::table('password_reset_tokens')->where([
                "email"=>$req->email,
                'token'=>$authToken
            ])->delete();
            return redirect()->route('auth.login')->with('success','Your Password reseted successfully not you can login.');
        }else{
            return view('auth.reset-password',["token"=>$authToken]);
        }
    }

    public function mailSend(){
        $data = [
            'name'=>'techsima',
            'amount'=>'INR 1000'
        ];
        Mail::to('mauryaupkar18@gmail.com')->send(new SendMail($data));
    }
}
