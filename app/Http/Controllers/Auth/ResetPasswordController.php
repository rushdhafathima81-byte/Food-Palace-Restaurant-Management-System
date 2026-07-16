<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{


public function showResetForm($token)
{
    return view('main.auth.reset-password',
    [
        'token'=>$token
    ]);
}



public function resetPassword(Request $request)
{


$request->validate([
'email'=>'required|email',
'password'=>'required|min:8|confirmed'
]);


$status = Password::reset(

$request->only(
'email',
'password',
'password_confirmation',
'token'
),

function($user,$password){

$user->forceFill([

'password'=>Hash::make($password)

])->save();

}

);



return redirect()->route('login')
->with('message','Password changed successfully');

}


}