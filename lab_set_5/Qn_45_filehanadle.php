
<?php
$file="student.txt";

if(file_exists($file)){
    echo "File exists.<br>";
}else{
    echo "File does not exist.<br>";
}

$fp=fopen($file,"w");
fwrite($fp,"Name: Pawan\nCourse: BIM\nMarks: 85");
echo "Data written successfully.<br>";
fclose($fp);

$fp=fopen($file,"r");
echo "<br>File Contents:<br>";
echo fread($fp,filesize($file));
fclose($fp);

echo "<br><br>File Permissions: ".substr(sprintf("%o",fileperms($file)),-4);

chmod($file,0644);
echo "<br>Permissions changed successfully.<br>";

if(rename($file,"newstudent.txt")){
    echo "File renamed successfully.";
}else{
    echo "File renaming failed.";
}
?>
