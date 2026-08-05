<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\MenuItem;


class AuthController extends Controller
{
    // public function authenticate(Request $request)
    // {
    //     $credentials = $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     if (Auth::attempt($credentials)) {
    //         $request->session()->regenerate();
    //         return redirect()->route('dashboard');
    //     }

    //     return back()->with('error', 'Invalid Email or Password');
    // }

    public function authenticate(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // எந்த page-ல இருந்து login popup திறந்ததோ, அதுக்கு எங்க போகணும்னு mapping
        $map = [
            'productdetails' => 'cartitems',
            'menu'           => 'cartitems',
            // தேவைனா இன்னும் pages சேர்க்கலாம்
        ];

        $currentRoute = $request->input('redirect_from');
        $redirectTo = $map[$currentRoute] ?? 'dashboard'; // default dashboard
        $redirectId   = $request->input('redirect_id');

        // if ($redirectTo === 'cartitems' && $redirectId) {
        //     return redirect()->route('cartitems', ['id' => $redirectId]);
            
        // }

        if ($redirectTo === 'cartitems' && $redirectId) {

    $product=MenuItem::find($request->product_id);

    if($product){

        $cart=session()->get('cart',[]);

        if(isset($cart[$product->id])){

            $cart[$product->id]['qty']++;

        }else{

            $cart[$product->id]=[

                'name'=>$product->name,

                'price'=>$product->price,

                'image'=>$product->image,

                'qty'=>1

            ];

        }

        session()->put('cart',$cart);

    }

    return redirect()->route('cartitems',[
        'id'=>$redirectId
    ]);

}

        // return redirect()->route($redirectTo);
        return redirect()->route('home');
    }

    return back()->with('error', 'Invalid Email or Password');
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function register()
    {
        return view('main.auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:20',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = User::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'phone_number' =>  $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'status' => 'active',
        ]);

        Auth::login($user);

<<<<<<< HEAD
        return redirect()->route('profile.edit')->with('info', 'Welcome! Please complete your profile.');
=======
        // return redirect()->route('dashboard');
         return redirect()->route('home');
>>>>>>> 5355222ef78ba0dbea2de7b0dc314642ba7bcc75
    }
}