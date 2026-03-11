<!DOCTYPE html>
<html>
<head>
    <title>Home Page</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color: #f2f2f2;
        }

        .home-container{
            max-width: 600px;
            margin: 120px auto;
            padding: 40px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
    </style>

</head>

<body>

<div class="container">

    <div class="home-container">

        <h1 class="mb-3">Welcome to the Student Registration System</h1>

        <p class="text-muted mb-4">
            This activity demonstrates Laravel routes, controllers,
            Blade templates, and form validation.
        </p>

        <a href="{{ route('register.form') }}" class="btn btn-primary">
            Go to Registration Form
        </a>

    </div>

</div>

</body>
</html>