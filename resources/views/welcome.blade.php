<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome</title>
    <!-- Add Tailwind CSS CDN for quick styling -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="text-center bg-white shadow-xl rounded-lg p-10 w-full max-w-md">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Welcome to Our App</h1>
        <p class="text-gray-500 mb-8">Please login or register to continue</p>

        <div class="flex justify-center space-x-4">
            @if (Route::has('login'))
                <a href="{{ route('login') }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded transition">
                    Login
                </a>
            @endif

            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                    class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded transition">
                    Register
                </a>
            @endif
        </div>
    </div>

</body>
</html>
