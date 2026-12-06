
<!DOCTYPE html>
<html>
<head>
    <title>String Processing</title>
</head>
<body>
    <h2>String Processing</h2>
    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Sentence: <input type="text" name="sentence" required><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
    <?php
    if(isset($_POST['submit'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $sentence=$_POST['sentence'];

        $cname=trim($name);
        $pname=ucwords(strtolower($cname));
        $lowerEmail=strtolower(trim($email));
        $csentence=trim($sentence);
        $words=str_word_count($csentence);

        $reverse=strrev(str_replace(" ","",strtolower($csentence)));
        $original=str_replace(" ","",strtolower($csentence));

        echo "<h3>Results</h3>";
        echo "Original Name: $name<br>";
        echo "Processed Name: $pname<br><br>";

        echo "Original Email: $email<br>";
        echo "Processed Email: $lowerEmail<br><br>";

        echo "Original Sentence: $sentence<br>";
        echo "Processed Sentence: $csentence<br>";
        echo "Number of Words: $words<br>";

        if($original==$reverse){
            echo "Palindrome: Yes";
        }else{
            echo "Palindrome: No";
        }
    }
    ?>
</body>
</html>
