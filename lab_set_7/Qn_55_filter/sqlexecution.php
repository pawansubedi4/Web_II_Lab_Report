<?php
error_reporting(E_ERROR);
try{
    $connection =new mysqli('localhost','root',''); 
    if($connection->connect_errno!=0){
        throw new Exception('database connection error');
    }
    $sql ="use db_sdc_pawan";
    if ($connection->query($sql)){
      echo "database used";  
    }
    $sql1 ="/*CREATE TABLE student123(
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll INT,
    name VARCHAR(100),
    course VARCHAR(50),
    status VARCHAR(50)
    );*/
    INSERT INTO student(roll,name,course,status) VALUES
    (101,'Ram Sharma','BBA','Active'),
    (102,'Hari Thapa','BITM','Active'),
    (103,'Sita Karki','BHM','Inactive'),
    (104,'Gita Sharma','BITM','Inactive'),
    (105,'Ramesh Adhikari','BBA','Active');  ";
    if ($connection->query($sql1)){
      echo "table created successfully";  
    }
}catch(Exception $ex){
    die($ex->getmessage());
}
?>