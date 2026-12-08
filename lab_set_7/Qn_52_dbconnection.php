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
    $sql1 ="CREATE TABLE student (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    rank VARCHAR(50),
    status VARCHAR(50),
    image VARCHAR(255),
    created_by VARCHAR(100),
    updated_by VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)";
    if ($connection->query($sql1)){
      echo "table created successfully";  
    }
}catch(Exception $ex){
    die($ex->getmessage());
}
?>