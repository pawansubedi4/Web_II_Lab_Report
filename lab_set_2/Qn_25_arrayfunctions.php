<?php
$numbers=array(40,10,30,20,50);

echo "Original Array: ";
print_r($numbers);

echo "<br>Search 30: ";
if(in_array(30,$numbers)){
    echo "Element found";
}
else{
    echo "Element not found";
}

sort($numbers);
echo "<br>Ascending Order: ";
print_r($numbers);

rsort($numbers);
echo "<br>Descending Order: ";
print_r($numbers);

echo "<br>Total Elements: ";
echo count($numbers);

echo "<br>Sum of Elements: ";
echo array_sum($numbers);

echo "<br>Maximum Value: ";
echo max($numbers);

echo "<br>Minimum Value: ";
echo min($numbers);
?>