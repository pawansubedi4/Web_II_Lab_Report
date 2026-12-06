<?php
$file="students.csv";

if(!file_exists($file)){
    file_put_contents($file,"");
}

function display(){
    global $file;
    $fp=fopen($file,"r");

    echo "<h3>Student Records</h3>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Name</th><th>Course</th><th>Marks</th></tr>";

    while(($data=fgetcsv($fp))!==false){
        echo "<tr>";
        foreach($data as $value){
            echo "<td>$value</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
    fclose($fp);
}

function add($id,$name,$course,$marks){
    global $file;
    $fp=fopen($file,"a");
    fputcsv($fp,[$id,$name,$course,$marks]);
    fclose($fp);
    echo "Record added successfully.";
}

function search($id){
    global $file;
    $fp=fopen($file,"r");

    while(($data=fgetcsv($fp))!==false){
        if($data[0]==$id){
            echo "ID: $data[0]<br>Name: $data[1]<br>Course: $data[2]<br>Marks: $data[3]";
            fclose($fp);
            return;
        }
    }

    echo "Record not found.";
    fclose($fp);
}

function update($id,$name,$course,$marks){
    global $file;
    $records=[];
    $fp=fopen($file,"r");

    while(($data=fgetcsv($fp))!==false){
        if($data[0]==$id){
            $data=[$id,$name,$course,$marks];
        }
        $records[]=$data;
    }
    fclose($fp);

    $fp=fopen($file,"w");
    foreach($records as $data){
        fputcsv($fp,$data);
    }
    fclose($fp);
    echo "Record updated successfully.";
}

function delete($id){
    global $file;
    $records=[];
    $fp=fopen($file,"r");

    while(($data=fgetcsv($fp))!==false){
        if($data[0]!=$id){
            $records[]=$data;
        }
    }
    fclose($fp);

    $fp=fopen($file,"w");
    foreach($records as $data){
        fputcsv($fp,$data);
    }
    fclose($fp);
    echo "Record deleted successfully.";
}

if(isset($_POST["add"])){
    add($_POST["id"],$_POST["name"],$_POST["course"],$_POST["marks"]);
}

if(isset($_POST["display"])){
    display();
}

if(isset($_POST["search"])){
    search($_POST["id"]);
}

if(isset($_POST["update"])){
    update($_POST["id"],$_POST["name"],$_POST["course"],$_POST["marks"]);
}

if(isset($_POST["delete"])){
    delete($_POST["id"]);
}
?>

<h3>Student Record System</h3>

<form method="post">
    ID: <input type="text" name="id" required><br><br>
    Name: <input type="text" name="name"><br><br>
    Course: <input type="text" name="course"><br><br>
    Marks: <input type="number" name="marks"><br><br>

    <button name="add">Add</button>
    <button name="display">Display</button>
    <button name="search">Search</button>
    <button name="update">Update</button>
    <button name="delete">Delete</button>
</form>