<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Student Login</h1>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('student.login.submit') }}" method="POST">
        @csrf

        <label>Email</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required><br><br>

        <label>Student ID</label><br>
        <input type="password" name="student_id" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p><a href="{{ route('admin.login') }}">Admin login</a></p>
</body>
</html>
