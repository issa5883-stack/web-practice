<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.nav', ['area' => 'public'])

    <h1>Hello, {{ auth()->user()->name }}</h1>
    <p>You are logged in.</p>

    <ul>
        <li>Name: {{ auth()->user()->name }}</li>
        <li>Email: {{ auth()->user()->email }}</li>
    </ul>

</body>
</html>
