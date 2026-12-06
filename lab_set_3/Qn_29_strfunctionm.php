
<?php
$students=["Pawan","Ram","Sita","Hari","Gita","Rita","Samir","Nisha","Amit","Ramesh"];

echo "Original Array:<br>";
print_r($students);

echo "<br><br>Total Students: ".count($students);

$search="Sita";
echo "<br><br>Searching Student: ";
if(in_array($search,$students)){
    echo "$search Found";
}else{
    echo "$search Not Found";
}

sort($students);
echo "<br><br>Ascending Order:<br>";
print_r($students);

rsort($students);
echo "<br><br>Descending Order:<br>";
print_r($students);

$reverse=array_reverse($students);
echo "<br><br>Reversed Array:<br>";
print_r($reverse);

array_push($students,"Kiran","Anil");
echo "<br><br>After Adding Students:<br>";
print_r($students);

array_pop($students);
echo "<br><br>After Removing Last Student:<br>";
print_r($students);

$students[]="Pawan";
$students=array_unique($students);
echo "<br><br>After Removing Duplicate Values:<br>";
print_r($students);
?>