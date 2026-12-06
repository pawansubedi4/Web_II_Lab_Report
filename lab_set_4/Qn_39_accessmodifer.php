
<?php
class Student{
    public $name="Pawan";
    private $marks=85;
    protected $course="BIM";

    public function display(){
        echo "Name: ".$this->name."<br>";
        echo "Marks: ".$this->marks."<br>";
        echo "Course: ".$this->course."<br>";
    }

    private function showMarks(){
        echo $this->marks;
    }

    protected function showCourse(){
        echo $this->course;
    }
}

$obj=new Student();

echo "<h3>Student Information</h3>";
$obj->display();

echo "<br>Public Property: ".$obj->name;
?>
