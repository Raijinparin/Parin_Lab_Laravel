<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home - Student Registration</title>
    
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-gray-200 via-gray-300 to-gray-200 flex items-start justify-center min-h-screen">
    <div class="container mx-auto px-4 pt-12">
        <div class="bg-gray-100 border border-gray-300 pt-12 pb-10 px-10 rounded-lg shadow-lg w-full max-w-lg mx-auto text-center">
            <h1 class="text-3xl font-bold mb-6 text-gray-800">Welcome to the Student Registration System</h1>
            <p class="mb-8 text-gray-600">This activity demonstrates Laravel routes, controllers, Blade templates, and form validation.</p>

            <a href="{{ route('register.form') }}" class="inline-block bg-blue-700 text-white px-8 py-3 rounded hover:bg-blue-800 transition">
                Go to Registration Form
            </a>
        </div>
    </div>
</body>
</html>