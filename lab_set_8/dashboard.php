<?php
session_start();

$timeout=60;

if(!isset($_SESSION['username'])){
    header('Location: login.php');
    exit();
}

if(time()-$_SESSION['last_activity']>$timeout){
    session_unset();
    session_destroy();

    header('Location: login.php');
    exit();
}

$_SESSION['last_activity']=time();
?>

<html>
<head><title>Dashboard</title></head>
<body>

<h1>Welcome <?php echo $_SESSION['username']; ?></h1>

<p>You are logged in successfully.</p>

<a href="logout.php">Logout</a>

</body>
</html>