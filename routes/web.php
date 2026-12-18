<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AuthCheckMiddleware;

Route::view('/','index');
Route::middleware(AuthCheckMiddleware::class)->group(function(){
    Route::prefix('admin')->group(function(){
        Route::view('/','admin.dashboard')->name('dashboard');
        Route::controller(AdminController::class)->group(function(){
            Route::get('/users','getUser')->name('users');
            Route::match(['GET','POST'],'/create-users','createUsers')->name('create.users');
            Route::get('/delete-user/{id}','deleteUser')->name('delete.user');
            Route::match(['GET','POST'],'/edit-user/{id}','editUser')->name('edit.users');
        });
    });
});
Route::controller(AuthController::class)->group(function(){
    Route::match(['GET','POST'],'/auth-login','login')->name('auth.login');
    Route::match(['GET','POST'],'/auth-register','register')->name('auth.register');
    Route::match(['GET','POST'],'/auth-forget-password','forgetPassword')->name('auth.forget');
    Route::match(['GET','POST'],'/auth-reset-password/{token}','resetPassword')->name('auth.reset');
    Route::get('/auth-logout','logout')->name('auth.logout');
    Route::get('/send-mail','mailSend');
});

