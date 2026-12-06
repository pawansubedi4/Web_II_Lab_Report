
<?php
class Student{
    public $roll;
    public $name;
    public $course;
    public $marks;

    function display(){
        echo "Roll Number: ".$this->roll."<br>";
        echo "Name: ".$this->name."<br>";
        echo "Course: ".$this->course."<br>";
        echo "Marks: ".$this->marks."<br>";
    }
}

$obj=new Student();

$obj->roll=101;
$obj->name="Pawan";
$obj->course="BIM";
$obj->marks=85;

echo "<h3>Student Information</h3>";
$obj->display();
?>
