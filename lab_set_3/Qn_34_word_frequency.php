
<!DOCTYPE html>
<html>
<head>
    <title>Word Frequency</title>
</head>
<body>

    <h2>Word Frequency Counter</h2>

    <form method="post">
        Enter Sentence:
        <input type="text" name="sentence" required>
        <input type="submit" name="submit" value="Count Words">
    </form>

    <?php
    if(isset($_POST['submit'])){
        $sentence=strtolower(trim($_POST['sentence']));

        $words=str_word_count($sentence,1);
        $frequency=array_count_values($words);

        echo "<h3>Results</h3>";

        echo "Total Words: ".count($words)."<br><br>";

        echo "Word Frequency:<br>";

        foreach($frequency as $word=>$count){
            echo $word." : ".$count."<br>";
        }
    }
    ?>

</body>
</html>
