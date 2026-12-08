<!DOCTYPE html>
<html>
<head>
    <title>Home Page</title>
</head>
<body>

    <h1>Welcome to Student Management System</h1>

    <nav>
        <a href="{{ url('/') }}">Home</a> |
        <a href="{{ url('/about') }}">About</a> |
        <a href="{{ url('/contact') }}">Contact</a> |
        <a href="{{ url('/student') }}">Student</a> |
        <a href="{{ url('/register') }}">Registration</a> |
        <a href="{{ route('students.index') }}">Manage Students</a>
    </nav>

    <hr>

    <h2>Home Page</h2>
    <p>Welcome to our Student Management System.</p>
    <p>You can register students and manage their records.</p>

</body>
</html>
