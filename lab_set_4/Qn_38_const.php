
<?php
class Student{
    public $name;
    public $course;

    function __construct($name,$course){
        $this->name=$name;
        $this->course=$course;
        echo "Student object created.<br>";
    }

    function display(){
        echo "Name: ".$this->name."<br>";
        echo "Course: ".$this->course."<br>";
    }

    function __destruct(){
        echo "Student object destroyed.";
    }
}

$obj=new Student("Pawan","BIM");

echo "<h3>Student Information</h3>";
$obj->display();
?>
