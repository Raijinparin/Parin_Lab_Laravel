<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color: #f2f2f2;
        }

        .form-container{
            max-width: 550px;
            margin: 80px auto;
            padding: 30px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
    </style>

</head>
<body>

<div class="container">

    <div class="form-container">

        <h2 class="text-center mb-4">Student Registration Form</h2>

        <a href="{{ route('home') }}" class="btn btn-secondary btn-sm mb-3">← Back to Home</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="text" name="email" class="form-control" value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Age</label>
                <input type="number" name="age" class="form-control" value="{{ old('age') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Course</label>
                <select name="course" class="form-select">
                    <option value="">-- Select Course --</option>
                    <option value="BSIT" {{ old('course') == 'BSIT' ? 'selected' : '' }}>BSIT</option>
                    <option value="BSCS" {{ old('course') == 'BSCS' ? 'selected' : '' }}>BSCS</option>
                    <option value="BSEMC" {{ old('course') == 'BSEMC' ? 'selected' : '' }}>BSEMC</option>
                    <option value="BSIS" {{ old('course') == 'BSIS' ? 'selected' : '' }}>BSIS</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success w-100">
                Submit Registration
            </button>

        </form>

    </div>

</div>

</body>
</html>