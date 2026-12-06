<?php

namespace College;
class Student{
    public function display(){
        echo "Student Name: Pawan<br>";
        echo "Course: BIM<br>";
    }
}

namespace School;

class Teacher{
    public function display(){
        echo "Teacher Name: Ram<br>";
        echo "Subject: PHP<br>";
    }
}

namespace Main;

$s=new \College\Student();
$t=new \School\Teacher();

echo "<h3>Student Information</h3>";
$s->display();

echo "<h3>Teacher Information</h3>";
$t->display();
?>
