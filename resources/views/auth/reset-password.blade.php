@extends('main.layouts.app')

@section('content')


<section class="min-h-screen bg-gray-100 flex items-center justify-center">


<div class="bg-white shadow-xl rounded-3xl p-10 w-full max-w-md">


<h2 class="text-3xl font-bold mb-8 text-center">
Reset Password
</h2>


<form method="POST" action="{{ route('password.update') }}">

@csrf


<input type="hidden" 
name="token"
value="{{ $token }}">


<input
    type="email"
    name="email"
    value="{{ old('email', $email ?? '') }}"
    placeholder="Email"
    class="w-full border-b-2 py-3 mb-5">



<input 
type="password"
name="password"
placeholder="New Password"
class="w-full border-b-2 py-3 mb-5">



<input 
type="password"
name="password_confirmation"
placeholder="Confirm Password"
class="w-full border-b-2 py-3 mb-8">



<button
class="w-full bg-orange-500 text-white py-3 rounded-full font-bold">

Reset Password

</button>


</form>


</div>


</section>


@endsection