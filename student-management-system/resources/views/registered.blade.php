<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
</head>
<body>

    <h2>Student Registered Successfully</h2>

    <p>Name: {{ $data['name'] }}</p>
    <p>Email: {{ $data['email'] }}</p>
    <p>Phone: {{ $data['phone'] }}</p>
    <p>Address: {{ $data['address'] }}</p>

</body>
</html>