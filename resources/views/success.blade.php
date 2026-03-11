<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Success</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md text-center">
        <h1 class="text-2xl font-semibold mb-4">Registration Successful</h1>
        <p class="mb-6">The student information has been submitted successfully.</p>

        <h3 class="font-medium mb-2">Submitted Information:</h3>
        <ul class="text-left list-disc list-inside">
            <li><strong>Full Name:</strong> {{ $full_name }}</li>
            <li><strong>Email:</strong> {{ $email }}</li>
            <li><strong>Age:</strong> {{ $age }}</li>
            <li><strong>Course:</strong> {{ $course }}</li>
        </ul>

        <a href="{{ route('register.form') }}" class="inline-block mt-6 bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
            Submit Another Response
        </a>
    </div>
</body>
</html>