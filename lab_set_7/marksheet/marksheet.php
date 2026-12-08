<?php
error_reporting(E_ERROR);

try{
    $connection=new mysqli('localhost','root','','db_sdc_pawan');

    if($connection->connect_errno!=0){
        throw new Exception('Database connection error');
    }

    $sql="SELECT * FROM marks";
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
<title>Student Marksheet</title>
</head>
<body>

<h1 align="center">Student Marksheet</h1>

<table border="1" cellpadding="8" cellspacing="0" align="center">

<tr>
    <th>Roll No</th>
    <th>Name</th>
    <th>PHP</th>
    <th>DBMS</th>
    <th>Networking</th>
    <th>Web Technology</th>
    <th>Math</th>
    <th>Total</th>
    <th>Percentage</th>
    <th>Grade</th>
</tr>

<?php foreach($data as $dta){

    $total=$dta['php']+$dta['dbms']+$dta['networking']+
    $dta['webtech']+$dta['math'];

    $percentage=$total/500*100;

    if($percentage>=90){
        $grade='A';
    }
    else if($percentage>=80){
        $grade='A-';
    }
    else if($percentage>=70){
        $grade='B+';
    }
    else if($percentage>=60){
        $grade='B';
    }
    else if($percentage>=50){
        $grade='B-';
    }
    else{
        $grade='F';
    }
?>

<tr>
    <td><?php echo $dta['roll']; ?></td>
    <td><?php echo $dta['name']; ?></td>
    <td><?php echo $dta['php']; ?></td>
    <td><?php echo $dta['dbms']; ?></td>
    <td><?php echo $dta['networking']; ?></td>
    <td><?php echo $dta['webtech']; ?></td>
    <td><?php echo $dta['math']; ?></td>
    <td><?php echo $total; ?></td>
    <td><?php echo number_format($percentage,2); ?>%</td>
    <td><?php echo $grade; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>