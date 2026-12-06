
<?php
$students=[
    "Pawan"=>85,
    "Ram"=>75,
    "Sita"=>90,
    "Hari"=>65,
    "Gita"=>80
];

echo "Original Array:<br>";
print_r($students);

echo "<br><br>Student Names:<br>";
print_r(array_keys($students));

echo "<br><br>Student Marks:<br>";
print_r(array_values($students));

$search="Sita";
echo "<br><br>Searching Student:<br>";
if(array_key_exists($search,$students)){
    echo "$search Found. Marks: ".$students[$search];
}else{
    echo "$search Not Found";
}

asort($students);
echo "<br><br>Marks in Ascending Order:<br>";
print_r($students);

arsort($students);
echo "<br><br>Marks in Descending Order:<br>";
print_r($students);

ksort($students);
echo "<br><br>Names in Ascending Order:<br>";
print_r($students);

krsort($students);
echo "<br><br>Names in Descending Order:<br>";
print_r($students);
?>
