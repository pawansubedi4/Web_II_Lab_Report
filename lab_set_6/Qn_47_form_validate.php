
<?php
$error=[];

if($_SERVER['REQUEST_METHOD']=='POST'){

    if(isset($_POST['name'])){
        $name=trim($_POST['name']);
        if(empty($name)){
            $error['name']='Enter Name';
        }
        else if(!preg_match('/^[A-Za-z ]+$/',$name)){
            $error['name']='Enter valid Name';
        }
    }

    if(isset($_POST['address'])){
        $address=trim($_POST['address']);
        if(empty($address)){
            $error['address']='Enter Address';
        }
    }

    if(isset($_POST['username'])){
        $username=trim($_POST['username']);
        if(empty($username)){
            $error['username']='Enter Username';
        }
        else if(!preg_match('/^[A-Za-z0-9_]{4,20}$/',$username)){
            $error['username']='Username must be 4-20 characters';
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

    if(isset($_POST['password'])){
        $password=$_POST['password'];
        if(empty($password)){
            $error['password']='Enter Password';
        }
        else if(strlen($password)<8){
            $error['password']='Password must be at least 8 characters';
        }
    }

    if(isset($_POST['website'])){
        $website=trim($_POST['website']);
        if(!empty($website) && !filter_var($website,FILTER_VALIDATE_URL)){
            $error['website']='Enter valid Website';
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

    if(!isset($_POST['gender'])){
        $error['gender']='Select Gender';
    }

    if(!isset($_POST['course']) || empty($_POST['course'])){
        $error['course']='Select Course';
    }

    if(empty($error)){
        echo "<h3>Registration Successful</h3>";
    }
}
?>

<html>
<head>
<title>Registration Form</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST">

Name:<br>
<input type="text" name="name" value="<?php echo htmlspecialchars($name??''); ?>">
<?php echo $error['name']??''; ?><br><br>

Address:<br>
<input type="text" name="address" value="<?php echo htmlspecialchars($address??''); ?>">
<?php echo $error['address']??''; ?><br><br>

Username:<br>
<input type="text" name="username" value="<?php echo htmlspecialchars($username??''); ?>">
<?php echo $error['username']??''; ?><br><br>

Email:<br>
<input type="text" name="email" value="<?php echo htmlspecialchars($email??''); ?>">
<?php echo $error['email']??''; ?><br><br>

Password:<br>
<input type="password" name="password">
<?php echo $error['password']??''; ?><br><br>

Website:<br>
<input type="text" name="website" value="<?php echo htmlspecialchars($website??''); ?>">
<?php echo $error['website']??''; ?><br><br>

Phone:<br>
<input type="text" name="phone" value="<?php echo htmlspecialchars($phone??''); ?>">
<?php echo $error['phone']??''; ?><br><br>

Gender:<br>
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Other"> Other
<?php echo $error['gender']??''; ?><br><br>

Course:<br>
<select name="course">
<option value="">Select Course</option>
<option value="BIM">BIM</option>
<option value="BCA">BCA</option>
<option value="BBA">BBA</option>
<option value="BBM">BBM</option>
</select>
<?php echo $error['course']??''; ?><br><br>

<button type="submit" name="register">Register</button>

</form>
</body>
</html>
