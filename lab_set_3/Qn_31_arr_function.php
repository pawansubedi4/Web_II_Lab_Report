
<?php
$classA=["Pawan","Ram","Sita","Hari","Gita"];
$classB=["Sita","Hari","Rita","Amit","Pawan"];

echo "Class A Students:<br>";
print_r($classA);

echo "<br><br>Class B Students:<br>";
print_r($classB);

$merged=array_merge($classA,$classB);
echo "<br><br>Combined Students:<br>";
print_r($merged);

$common=array_intersect($classA,$classB);
echo "<br><br>Common Students:<br>";
print_r($common);

$onlyA=array_diff($classA,$classB);
echo "<br><br>Students Only in Class A:<br>";
print_r($onlyA);
?>
