<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Disabled</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="text-center p-5 bg-white rounded shadow">
        <h1 class="mb-3 text-danger">Oops! 🚫</h1>
        <p class="mb-4">You can't register yourself. Only the admin can create new users.</p>
        <a href="{{ route('login') }}" class="btn" style="background: #197279;color:white">    Go to Login</a>
    </div>
</body>
</html>
