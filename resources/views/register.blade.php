<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration Form</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-gray-100 via-gray-200 to-gray-100 flex items-center justify-center min-h-screen">
    <div class="container mx-auto px-4 py-12">
        <div class="bg-white border border-gray-300 p-10 rounded-lg shadow-lg w-full max-w-lg mx-auto">
            <h1 class="text-3xl font-bold mb-6 text-center text-gray-900">Student Registration Form</h1>
            <div class="text-left mb-6">
                <a href="{{ route('home') }}" class="text-sm text-blue-600 hover:underline">&larr; Back to Home</a>
            </div>

            @if ($errors->any())
                <div class="mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST" class="mt-4">
                @csrf

                <table class="w-full text-sm">
                    <tbody>
                        <tr class="border-b bg-gray-50">
                            <td class="py-2 pr-4 font-medium">Full Name:</td>
                            <td class="py-2">
                                <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" class="w-full border border-gray-300 rounded px-3 py-2" />
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-2 pr-4 font-medium">Email Address:</td>
                            <td class="py-2">
                                <input type="text" name="email" id="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded px-3 py-2" />
                            </td>
                        </tr>
                        <tr class="border-b bg-gray-50">
                            <td class="py-2 pr-4 font-medium">Age:</td>
                            <td class="py-2">
                                <input type="number" name="age" id="age" value="{{ old('age') }}" class="w-full border border-gray-300 rounded px-3 py-2" />
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-2 pr-4 font-medium">Course:</td>
                            <td class="py-2">
                                <select name="course" id="course" class="w-full border border-gray-300 rounded px-3 py-2">
                                    <option value="">-- Select Course --</option>
                                    <option value="BSIT" {{ old('course') == 'BSIT' ? 'selected' : '' }}>BSIT</option>
                                    <option value="BSCS" {{ old('course') == 'BSCS' ? 'selected' : '' }}>BSCS</option>
                                    <option value="BSEMC" {{ old('course') == 'BSEMC' ? 'selected' : '' }}>BSEMC</option>
                                    <option value="BSIS" {{ old('course') == 'BSIS' ? 'selected' : '' }}>BSIS</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <button type="submit" class="mt-6 w-full bg-green-400 text-white py-3 rounded hover:bg-green-500 font-semibold">Submit Registration</button>
            </form>
        </div>
    </div>
</body>
</html>