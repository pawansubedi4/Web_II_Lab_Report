<?php
error_reporting(E_ERROR);

try{
    $connection=new mysqli('localhost','root','','db_sdc_pawan');

    if($connection->connect_errno!=0){
        throw new Exception('Database connection error');
    }

    $course=$_GET['course']??'';
    $status=$_GET['status']??'';
    $roll=$_GET['roll']??'';

    $sql="SELECT * FROM student123 WHERE 1=1";

    if(!empty($course)){
        $sql.=" AND course='$course'";
    }

    if(!empty($status)){
        $sql.=" AND status='$status'";
    }

    if(!empty($roll)){
        $sql.=" AND roll='$roll'";
    }

    $result=$connection->query($sql);

    $data=[];

    if($result->num_rows>0){
        while($row=$result->fetch_assoc()){
            array_push($data,$row);
        }
    }

}
catch(Exception $ex){
    die($ex->getMessage());
}
?>

<html>
<head>
    <title>Search Student Records</title>
</head>
<body>

<h1>Search Student Records</h1>

<form method="GET" action="">

<label>Course</label><br>
<select name="course">
    <option value="">All Courses</option>
    <option value="BBA" <?php if($course=='BBA') echo 'selected'; ?>>BBA</option>
    <option value="BITM" <?php if($course=='BITM') echo 'selected'; ?>>BITM</option>
    <option value="BHM" <?php if($course=='BHM') echo 'selected'; ?>>BHM</option>
</select><br><br>

<label>Status</label><br>
<select name="status">
    <option value="">All Status</option>
    <option value="Active" <?php if($status=='Active') echo 'selected'; ?>>Active</option>
    <option value="Inactive" <?php if($status=='Inactive') echo 'selected'; ?>>Inactive</option>
</select><br><br>

<label>Roll Number</label><br>
<input type="text" name="roll" value="<?php echo $roll; ?>"><br><br>

<button type="submit" name="search">Search</button>
<a href="search.php">Reset</a>

</form>

<h2>Student Records</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Roll Number</th>
    <th>Name</th>
    <th>Course</th>
    <th>Status</th>
</tr>

<?php if(count($data)>0){ ?>
    <?php foreach($data as $dta){ ?>
    <tr>
        <td><?php echo $dta['id']; ?></td>
        <td><?php echo $dta['roll']; ?></td>
        <td><?php echo $dta['name']; ?></td>
        <td><?php echo $dta['course']; ?></td>
        <td><?php echo $dta['status']; ?></td>
    </tr>
    <?php } ?>
<?php }else{ ?>
    <tr>
        <td colspan="5">No records found</td>
    </tr>
<?php } ?>

</table>

</body>
</html>