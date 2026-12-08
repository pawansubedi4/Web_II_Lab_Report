<?php
error_reporting(E_ERROR);
$error=[];

if($_SERVER['REQUEST_METHOD']=='POST'){

    $email=trim($_POST['email']);
    $subject=trim($_POST['subject']);
    $message=trim($_POST['message']);

    if(empty($email)){
        $error['email']='Enter Email';
    }
    else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $error['email']='Enter valid Email';
    }

    if(empty($subject)){
        $error['subject']='Enter Subject';
    }

    if(empty($message)){
        $error['message']='Enter Message';
    }

    if(count($error)==0){
        try{
            if(mail($email,$subject,$message)){
                $success='Email sent successfully';
            }
            else{
                throw new Exception('Failed to send email');
            }
        }
        catch(Exception $ex){
            $fail=$ex->getMessage();
        }
    }
}
?>

<html>
<head>
<title>Send Email</title>
</head>
<body>

<h1>Send Email Notification</h1>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<?php if(isset($fail)) echo "<p style='color:red;'>$fail</p>"; ?>

<form method="POST" action="">

<label>Recipient Email</label><br>
<input type="email" name="email" value="<?php echo $email??'' ?>">
<?php echo $error['email']??''; ?><br><br>

<label>Subject</label><br>
<input type="text" name="subject" value="<?php echo $subject??'' ?>">
<?php echo $error['subject']??''; ?><br><br>

<label>Message</label><br>
<textarea name="message"><?php echo $message??''; ?></textarea>
<?php echo $error['message']??''; ?><br><br>

<button type="submit" name="send">Send Email</button>

</form>

</body>
</html>