
<?php
abstract class Person{
    abstract function display();
    function greed(){
        echo "hi";  
    }
}

interface Student{
    public function showCourse();
}

class Pawan extends Person implements Student{
    public function display(){
        echo "Name: Pawan<br>";
    }

    public function showCourse(){
        echo "Course: BIM<br>";
    }
}

$obj=new Pawan();

echo "<h3>Student Information</h3>";
$obj->display();
$obj->showCourse();
$obj->greed();
?>
