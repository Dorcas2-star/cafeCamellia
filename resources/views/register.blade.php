<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register | Coffee Camellia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <form class="bg-white p-8 rounded-lg shadow-md w-full max-w-md" method="post" action="{{route('registeruser')}}">
        @csrf
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Create an Account</h1>

        @if ($errors->any())
        @foreach ($errors->all() as $error)
        <p class="text-red-500">{{$error}}</p>
        @endforeach
        @endif
        
        <!-- Full Name -->
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-medium mb-2">UserName</label>
            <input 
                type="text" 
                id="name" 
                name="username" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amber-500"
                placeholder="John Doe"
                required
            >
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amber-500"
                placeholder="your@email.com"
                required
            >
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-gray-700 text-sm font-medium mb-2">Password</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amber-500"
                placeholder="••••••••"
                minlength="8"
                required
            >
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-gray-700 text-sm font-medium mb-2">Confirm Password</label>
            <input 
                type="password" 
                id="password_confirmation" 
                name="password_confirmation" 
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amber-500"
                placeholder="••••••••"
                required
            >
        </div>

        <!-- Register Button -->
        <button 
            type="submit" 
            class="w-full bg-amber-600 text-white py-2 px-4 rounded-md hover:bg-amber-700 transition duration-200 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2"
        >
            Register
        </button>

        <!-- Login Link -->
        <p class="mt-4 text-center text-gray-600 text-sm">
            Already have an account? 
            <a href="/" class="text-amber-600 hover:underline font-medium">Login</a>
        </p>
    </form>
</body>
</html>