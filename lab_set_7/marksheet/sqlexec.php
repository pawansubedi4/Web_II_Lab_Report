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
    $sql1 ="/*CREATE TABLE marks(
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll INT,
    name VARCHAR(100),
    php INT,
    dbms INT,
    networking INT,
    webtech INT,
    math INT
    );*/
    INSERT INTO marks(roll,name,php,dbms,networking,webtech,math) VALUES
    (101,'Ram Sharma',85,78,80,90,75),
    (102,'Hari Thapa',65,70,72,68,80),
    (103,'Sita Karki',45,55,60,50,58);  ";
    if ($connection->query($sql1)){
      echo "table created successfully";  
    }
}catch(Exception $ex){
    die($ex->getmessage());
}
?>