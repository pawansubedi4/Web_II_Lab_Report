
<?php
$students=["Pawan","Ram","Sita","Hari","Gita","Rita","Amit","Nisha","Samir","Ramesh"];

echo "Original Array:<br>";
print_r($students);

$slice=array_slice($students,2,4);
echo "<br><br>Selected Students:<br>";
print_r($slice);

echo "<br><br>Before Removing Elements:<br>";
print_r($students);

array_splice($students,2,2);
echo "<br><br>After Removing Elements:<br>";
print_r($students);

array_splice($students,1,2,["Kiran","Anil"]);
echo "<br><br>After Replacing Elements:<br>";
print_r($students);
?>
