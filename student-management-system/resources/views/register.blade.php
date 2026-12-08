<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

    <h2>Student Registration Form</h2>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('student.store') }}" method="POST">
        @csrf

        Name:
        <input type="text" name="name" value="{{ old('name') }}">
        <br><br>

        Email:
        <input type="email" name="email" value="{{ old('email') }}">
        <br><br>

        Phone:
        <input type="text" name="phone" value="{{ old('phone') }}">
        <br><br>

        Address:
        <input type="text" name="address" value="{{ old('address') }}">
        <br><br>

        <button type="submit">Register</button>
    </form>

</body>
</html>