<?php
try{
    $connection=new mysqli('localhost','root','','db_sdc_pawan');

    if($connection->connect_errno!=0){
        throw new Exception('Database connection error');
    }

    $sql="SELECT * FROM student";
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
<head><title>Student Records</title></head>
<body>

<h1>Student Records</h1>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Rank</th>
<th>Status</th>
<th>Image</th>
<th>Created By</th>
<th>Updated By</th>
<th>Created At</th>
<th>Updated At</th>
<th>Action</th>
</tr>

<?php foreach($data as $dta){ ?>
<tr>
<td><?php echo $dta['id']; ?></td>
<td><?php echo $dta['name']; ?></td>
<td><?php echo $dta['rank']; ?></td>
<td><?php echo $dta['status']; ?></td>
<td><img src="images/<?php echo $dta['image']; ?>" width="70"></td>
<td><?php echo $dta['created_by']; ?></td>
<td><?php echo $dta['updated_by']; ?></td>
<td><?php echo $dta['created_at']; ?></td>
<td><?php echo $dta['updated_at']; ?></td>
<td>
<a onclick="return confirm('Are you sure to delete?')" href="delete.php?id=<?php echo $dta['id']; ?>">Delete</a>

<a href="edit.php?id=<?php echo $dta['id']; ?>">Edit</a>
</td>
</tr>
<?php } ?>

</table>
</body>
</html>