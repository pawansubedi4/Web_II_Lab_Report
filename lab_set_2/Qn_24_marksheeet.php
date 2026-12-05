
<?php
$student=array(
    "Name"=>"Pawan Subedi",
    "Roll No"=>101,
    "Class"=>"BIM",
    "Marks"=>array(
        "PHP"=>85,
        "DBMS"=>78,
        "Networking"=>80,
        "Statistics"=>75,
        "Java"=>82
    )
);

$total=array_sum($student["Marks"]);
$count=count($student["Marks"]);
$percentage=$total/$count;

if($percentage>=80){
    $grade="A";
}elseif($percentage>=70){
    $grade="B+";
}elseif($percentage>=60){
    $grade="B";
}elseif($percentage>=50){
    $grade="B-";
}else{
    $grade="F";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Mark Sheet</title>
</head>
<body>
    <h2>Student Mark Sheet</h2>

    <p>Name: <?php echo $student["Name"]; ?></p>
    <p>Roll No: <?php echo $student["Roll No"]; ?></p>
    <p>Class: <?php echo $student["Class"]; ?></p>

    <table border="1" cellpadding="10">
        <tr>
            <th>Subject</th>
            <th>Marks</th>
        </tr>

        <?php
        foreach($student["Marks"] as $subject=>$marks){
            echo "<tr>";
            echo "<td>$subject</td>";
            echo "<td>$marks</td>";
            echo "</tr>";
        }
        ?>

        <tr>
            <th>Total</th>
            <th><?php echo $total; ?></th>
        </tr>
        <tr>
            <th>Percentage</th>
            <th><?php echo number_format($percentage,2); ?>%</th>
        </tr>
        <tr>
            <th>Grade</th>
            <th><?php echo $grade; ?></th>
        </tr>
    </table>
</body>
</html>
