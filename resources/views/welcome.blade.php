<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Coffee Camellia</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <form class="bg-white p-8 rounded-lg shadow-md w-full max-w-md" method="post" action="{{route('loginuser')}}">
        @csrf
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Welcome to Coffee Camellia</h1>
        @if ($errors->has('login'))
            <p class="text-red-500 mb-4 text-center">{{ $errors->first('login') }}</p>
        @endif

        <div class="mb-6">
            <label for="email" class="block text-gray-700 text-sm font-medium mb-2">Email</label>
            <input type="email" id="email" name="email"
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amber-500"
                placeholder="Enter your email">
            <p>
                @error('email')
                    <p class="text-red-500">{{$message}}</p>
                @enderror
            </p>
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-gray-700 text-sm font-medium mb-2">Password</label>
            <input type="password" id="password" name="password"
                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-amber-500"
                placeholder="••••••••">
            <p class="text-red-500">
                @error('email')
                    <p class="text-red-500">{{$message}}</p>
                @enderror
            </p>
        </div>

        <button type="submit"
            class="w-full bg-amber-600 text-white py-2 px-4 rounded-md hover:bg-amber-700 transition duration-200 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
            Login
        </button>

        <p class="mt-4 text-center text-gray-600 text-sm">
            Don't have an account?
            <a href="/register" class="text-amber-600 hover:underline font-medium">Register</a>
        </p>
    </form>
</body>

</html>