<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=trim($_POST['name']);

    if(!empty($name)){
        setcookie('username',$name,time()+3600);
        header('Location: displaycookie.php');
        exit();
    }
}
?>

<html>
<head>
    <title>Create Cookie</title>
</head>
<body>

<h1>Create User Cookie</h1>

<form method="POST">
    <label>Enter Your Name</label><br>
    <input type="text" name="name" required><br><br>

    <button type="submit">Save Cookie</button>
</form>

</body>
</html>