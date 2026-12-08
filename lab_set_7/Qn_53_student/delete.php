<?php
error_reporting(E_ERROR);
$id=$_GET['id'];

try{
    $connection=new mysqli('localhost','root','','db_sdc_pawan');

    if($connection->connect_errno!=0){
        throw new Exception('Database connection error');
    }

    $sql="DELETE FROM student WHERE id=$id";
    $connection->query($sql);

    if($connection->affected_rows==1){
        ?>
        <script>
        alert('Record deleted successfully');
        setTimeout(function(){
            window.location.href='display.php';
        },100);
        </script>
        <?php
    }
    else{
        throw new Exception('Record deletion error');
    }
}
catch(Exception $ex){
    die($ex->getMessage());
}
?>