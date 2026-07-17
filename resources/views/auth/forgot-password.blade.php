
<div class="bg-white shadow-xl rounded-3xl p-10 w-full max-w-md">


    <h2 class="text-3xl font-bold text-center mb-8">
        Forgot Password
    </h2>


    @if(session('message'))

        <p class="text-green-600 mb-5">
            {{ session('message') }}
        </p>

    @endif


    <form method="POST" action="{{ route('password.email') }}">

        @csrf


        <label class="block mb-2 font-medium">
            Email Address
        </label>


        <input 
            type="email"
            name="email"
            placeholder="Enter your email"
            class="w-full border-b-2 border-gray-400 outline-none py-3 pl-3 mb-8">


        <button
            class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-full font-bold">

            Send Reset Link

        </button>


    </form>


</div>


