<?php
error_reporting(E_ERROR);
$error=[];
$id=$_GET['id'];

try{
    $connection=new mysqli('localhost','root','','db_sdc_pawan');

    if($connection->connect_errno!=0){
        throw new Exception('Database connection error');
    }

    $result=$connection->query("SELECT * FROM student WHERE id=$id");
    $row=$result->fetch_assoc();

    if(!$row){
        throw new Exception('Record not found');
    }

    $name=$row['name'];
    $rank=$row['rank'];
    $status=$row['status'];
    $image=$row['image'];
    $created_by=$row['created_by'];
    $updated_by=$row['updated_by'];
}
catch(Exception $ex){
    die($ex->getMessage());
}

if($_SERVER['REQUEST_METHOD']=='POST'){

    $name=trim($_POST['name']);
    $rank=trim($_POST['rank']);
    $status=$_POST['status'];
    $updated_by=trim($_POST['updated_by']);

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

    if(empty($updated_by)){
        $error['updated_by']='Enter Updated By';
    }

    $new_image=$_FILES['image']['name'];

    if(!empty($new_image)){
        $image=$new_image;
    }

    if(count($error)==0){
        try{
            if(!empty($new_image)){
                move_uploaded_file($_FILES['image']['tmp_name'],'images/'.$image);
            }

            $sql="UPDATE student SET name='$name',rank='$rank',
            status='$status',image='$image',updated_by='$updated_by'
            WHERE id=$id";

            if($connection->query($sql)==true){
                $success='Record updated successfully';
                ?>
                <script>
                setTimeout(function(){
                    window.location.href='display.php';
                },1000);
                </script>
                <?php
            }
            else{
                throw new Exception('Failed to update record');
            }
        }
        catch(Exception $ex){
            $fail=$ex->getMessage();
        }
    }
}
?>

<html>
<head><title>Update Student</title></head>
<body>

<h1>Update Student Records</h1>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<?php if(isset($fail)) echo "<p style='color:red;'>$fail</p>"; ?>

<form method="POST" enctype="multipart/form-data">

<label>Name</label><br>
<input type="text" name="name" value="<?php echo $name; ?>">
<?php echo $error['name']??''; ?><br><br>

<label>Rank</label><br>
<input type="text" name="rank" value="<?php echo $rank; ?>">
<?php echo $error['rank']??''; ?><br><br>

<label>Status</label><br>
<select name="status">
<option value="">Select Status</option>
<option value="Active" <?php if($status=='Active') echo 'selected'; ?>>Active</option>
<option value="Inactive" <?php if($status=='Inactive') echo 'selected'; ?>>Inactive</option>
</select>
<?php echo $error['status']??''; ?><br><br>

<label>Current Image</label><br>
<img src="images/<?php echo $image; ?>" width="70"><br><br>

<label>Choose New Image</label><br>
<input type="file" name="image"><br><br>

<label>Updated By</label><br>
<input type="text" name="updated_by" value="<?php echo $updated_by; ?>">
<?php echo $error['updated_by']??''; ?><br><br>

<button type="submit" name="update">Update</button>

</form>
</body>
</html>