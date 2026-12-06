
<!DOCTYPE html>
<html>
<head>
    <title>String Functions</title>
</head>
<body>
    <form method="post">
        Enter a sentence:
        <input type="text" name="sentence" required>
        <br><br>

        Enter word to search:
        <input type="text" name="search" required>
        <br><br>

        Enter replacement word:
        <input type="text" name="replace" required>
        <br><br>

        <input type="submit" name="submit" value="Submit">
    </form>

    <?php
    if(isset($_POST['submit'])){
        $str=$_POST['sentence'];
        $search=$_POST['searc h'];
        $replace=$_POST['replace'];

        echo "<h3>String Functions Output</h3>";
        echo "Number of Characters: ".strlen($str)."<br>";
        echo "Number of Words: ".str_word_count($str)."<br>";
        echo "Uppercase: ".strtoupper($str)."<br>";
        echo "Lowercase: ".strtolower($str)."<br>";
        echo "Reversed String: ".strrev($str)."<br>";
        echo "Trimmed String: ".trim($str)."<br>";

        $pos=strpos($str,$search);

        if($pos!==false){
            echo "Position of Word: ".$pos."<br>";
        }else{
            echo "Word not found<br>";
        }
        echo "After Replacement: ".str_replace($search,$replace,$str);
    }
    ?>
</body>
</html>
