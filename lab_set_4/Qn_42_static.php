
<?php
class Student{
    public static $college="Shanker Dev Campus";
    public static $count=0;

    function __construct(){
        self::$count++;
    }

    public static function display(){
        echo "College: ".self::$college."<br>";
        echo "Total Students: ".self::$count."<br>";
    }
}

$s1=new Student();
$s2=new Student();
$s3=new Student();

echo "<h3>Student Information</h3>";
Student::display();
?>
