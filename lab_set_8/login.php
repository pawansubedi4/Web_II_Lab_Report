<?php
session_start();

if($_SERVER['REQUEST_METHOD']=='POST'){
    $username=$_POST['username'];
    $password=$_POST['password'];

    if($username=='admin' && $password=='123'){
        $_SESSION['username']=$username;
        $_SESSION['last_activity']=time();

        header('Location: dashboard.php');
        exit();
    }
    else{
        $error='Invalid username or password';
    }
}
?>

<html>
<head><title>Login</title></head>
<body>

<h1>Login Form</h1>

<?php echo $error??''; ?>

<form method="POST">
    Username:<br>
    <input type="text" name="username"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>