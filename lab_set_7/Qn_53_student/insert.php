<?php
error_reporting(E_ERROR);
$error=[];

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=trim($_POST['name']);
    $rank=trim($_POST['rank']);
    $status=$_POST['status'];
    $created_by=trim($_POST['created_by']);
    $image=$_FILES['image']['name'];

    if(empty($name)){
        $error['name']='Enter Name';
    }
    else if(!preg_match('/^[A-Z][a-z]+(\s[A-Z][a-z]+)*$/',$name)){
        $error['name']='Enter valid Name';
    }

    if(empty($rank)){
        $error['rank']='Enter Rank';
    }

    if(empty($status)){
        $error['status']='Select Status';
    }

    if(empty($created_by)){
        $error['created_by']='Enter Created By';
    }

    if(empty($image)){
        $error['image']='Select Image';
    }

    if(count($error)==0){
        try{
            $connection=new mysqli('localhost','root','','db_sdc_pawan');

            if($connection->connect_errno!=0){
                throw new Exception('Database connection error');
            }

            move_uploaded_file($_FILES['image']['tmp_name'],'images/'.$image);

            $sql="INSERT INTO student(name,rank,status,image,created_by)
            VALUES('$name','$rank','$status','$image','$created_by')";

            if($connection->query($sql)==true){
                $success='Record inserted successfully';
            }
            else{
                throw new Exception('Failed to insert record');
            }
        }
        catch(Exception $ex){
            $fail=$ex->getMessage();
        }
    }
}
?>

<html>
<head><title>Student Registration</title></head>
<body>
<h1>Student Registration Form</h1>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<?php if(isset($fail)) echo "<p style='color:red;'>$fail</p>"; ?>

<form method="POST" enctype="multipart/form-data">

<label>Name</label><br>
<input type="text" name="name" value="<?php echo $name??'' ?>">
<?php echo $error['name']??''; ?><br><br>

<label>Rank</label><br>
<input type="text" name="rank" value="<?php echo $rank??'' ?>">
<?php echo $error['rank']??''; ?><br><br>

<label>Status</label><br>
<select name="status">
<option value="">Select Status</option>
<option value="Active">Active</option>
<option value="Inactive">Inactive</option>
</select>
<?php echo $error['status']??''; ?><br><br>

<label>Image</label><br>
<input type="file" name="image">
<?php echo $error['image']??''; ?><br><br>

<label>Created By</label><br>
<input type="text" name="created_by" value="<?php echo $created_by??'' ?>">
<?php echo $error['created_by']??''; ?><br><br>

<button type="submit" name="register">Register</button>

</form>
</body>
</html>