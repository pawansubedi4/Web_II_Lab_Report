
<!DOCTYPE html>
<html>
<head>
    <title>String Functions</title>
</head>
<body>
    <h2>String Operations</h2>
    <form method="post">
        First String: <input type="text" name="str1" required><br><br>
        Second String: <input type="text" name="str2" required><br><br>
        Search Word: <input type="text" name="search" required><br><br>
        Email Address: <input type="email" name="email" required><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
    <?php
    if(isset($_POST['submit'])){
        $str1=$_POST['str1'];
        $str2=$_POST['str2'];
        $search=$_POST['search'];
        $email=$_POST['email'];
        echo "<h3>Results</h3>";
        if(strcmp($str1,$str2)==0){
            echo "Strings are Equal<br>";
        }else{
            echo "Strings are Not Equal<br>";
        }
        if(strpos($str1,$search)!==false){
            echo "Substring Found at Position: ".strpos($str1,$search)."<br>";
        }else{
            echo "Substring Not Found<br>";
        }
        echo "Extracted Substring: ".substr($str1,0,5)."<br>";
        $parts=explode("@",$email);
        echo "Username: ".$parts[0]."<br>";
        echo "Domain: ".$parts[1]."<br>";
    }
    ?>
</body>
</html>
