
<?php
class Person{
    public $name;
    public $age;

    function __construct($name,$age){
        $this->name=$name;
        $this->age=$age;
    }

    function display(){
        echo "Name: ".$this->name."<br>";
        echo "Age: ".$this->age."<br>";
    }
}

class Student extends Person{
    public $course;

    function __construct($name,$age,$course){
        parent::__construct($name,$age);
        $this->course=$course;
    }

    function showStudent(){
        $this->display();
        echo "Course: ".$this->course."<br>";
    }
}

class Teacher extends Person{
    public $subject;

    function __construct($name,$age,$subject){
        parent::__construct($name,$age);
        $this->subject=$subject;
    }

    function showTeacher(){
        $this->display();
        echo "Subject: ".$this->subject."<br>";
    }
}

$s=new Student("Pawan",20,"BIM");
$t=new Teacher("Ram",35,"PHP");

echo "<h3>Student Information</h3>";
$s->showStudent();

echo "<h3>Teacher Information</h3>";
$t->showTeacher();
?>
