
<?php
$error=[];

if($_SERVER['REQUEST_METHOD']=='POST'){

    if(isset($_POST['username'])){
        $username=trim($_POST['username']);
        if(empty($username)){
            $error['username']='Enter Username';
        }
        else if(!preg_match('/^[A-Za-z0-9_]{4,20}$/',$username)){
            $error['username']='Enter valid Username';
        }
    }

    if(isset($_POST['email'])){
        $email=trim($_POST['email']);
        if(empty($email)){
            $error['email']='Enter Email';
        }
        else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
            $error['email']='Enter valid Email';
        }
    }

    if(isset($_POST['dob'])){
        $dob=$_POST['dob'];
        if(empty($dob)){
            $error['dob']='Enter Date of Birth';
        }
        else if(strtotime($dob)>time()){
            $error['dob']='Enter valid Date of Birth';
        }
    }

    if(isset($_POST['phone'])){
        $phone=trim($_POST['phone']);
        if(empty($phone)){
            $error['phone']='Enter Phone Number';
        }
        else if(!preg_match('/^(97|98)[0-9]{8}$/',$phone)){
            $error['phone']='Enter valid Phone Number';
        }
    }

    if(empty($error)){
        $data="$username,$email,$dob,$phone\n";
        file_put_contents('users.txt',$data,FILE_APPEND);
        echo "Registration successful.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h2>User Registration Form</h2>

<form method="POST">

    Username:<br>
    <input type="text" name="username" value="<?php echo htmlspecialchars($username??''); ?>">
    <?php echo $error['username']??''; ?>
    <br><br>

    Email:<br>
    <input type="text" name="email" value="<?php echo htmlspecialchars($email??''); ?>">
    <?php echo $error['email']??''; ?>
    <br><br>

    Date of Birth:<br>
    <input type="date" name="dob" value="<?php echo $dob??''; ?>">
    <?php echo $error['dob']??''; ?>
    <br><br>

    Phone Number:<br>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($phone??''); ?>">
    <?php echo $error['phone']??''; ?>
    <br><br>

    <button type="submit" name="register">Register</button>

</form>

</body>
</html>
