
<!DOCTYPE html>
<html>
<head>
    <title>Exception Handling</title>
</head>
<body>

    <h2>Check Student Age</h2>

    <form method="post">
        Enter Age:
        <input type="number" name="age" required>
        <input type="submit" name="submit" value="Submit">
    </form>

    <?php
    if(isset($_POST['submit'])){
        $age=$_POST['age'];

        try{
            if($age<18){
                throw new Exception("Invalid Age! Age must be 18 or above.");
            }

            echo "Valid Age: ".$age."<br>";
        }
        catch(Exception $e){
            echo "Error: ".$e->getMessage()."<br>";
        }
        finally{
            echo "Program Execution Completed.";
        }
    }
    ?>

</body>
</html>
