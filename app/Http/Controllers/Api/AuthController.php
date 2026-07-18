<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
class AuthController extends Controller
{
    //

    public function register(Request $request){
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required|string|max:255',
            'email'=>'required|email|unique:users',
            'phone_number' => 'required|string|max:20',
            'password'=> 'required|min:8|confirmed'
        ]);

        $user = User::create([
            'firstname'=>$request->firstname,
            'lastname' => $request->lastname,
            'email'=>$request->email,
            'phone_number' => $request->phone_number,
            'password'=>Hash::make($request->password),
            'role'=>'customer',
            'status'=>'active'
            ]);
           
            $token = JWTAuth::fromUser($user);

            return response()->json([
                'message'=>'Register Success',
                'token'=> $token,
                'user'=>$user
            ]);
    }
   
    public function login(Request $request)
    {    

        $credentials = $request->only(
            'email',
            'password'
        );


        if(!$token = auth()->guard('api')->attempt($credentials))
        {
            return response()->json([
                'message'=>'Invalid Login'
            ],401);
        }


        return response()->json([
            'token'=>$token,
            'type'=>'Bearer'
        ]);
    }
     
    public function profile(){
        return response()->json(
            auth()->guard('api')->user()
         );
    }
    public function logout(){
        auth()->guard('api')->logout();
        return response()->json([
            'message'=> 'Logout Successfully'
            ]);
    }    


}