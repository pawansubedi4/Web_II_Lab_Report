
<?php
$person=array(
    array(
        "Name"=>"Pawan Subedi",
        "Address"=>"Kathmandu",
        "Email"=>"pawan@gmail.com",
        "Phone"=>"987656456456",
        "Website"=>"www.pawan.com"),
    array(
        "Name"=>"Ram Sharma",
        "Address"=>"Pokhara",
        "Email"=>"ram@gmail.com",
        "Phone"=>"9811111111",
        "Website"=>"www.ram.com"),
    array(
        "Name"=>"Hari Thapa",
        "Address"=>"Chitwan",
        "Email"=>"hari@gmail.com",
        "Phone"=>"9822222222",
        "Website"=>"www.hari.com"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Person Information</title>
</head>
<body>
    <h2>Person Information</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th>
            <th>Address</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Website</th>
        </tr>
        <?php
        foreach($person as $p){
            echo "<tr>";
            echo "<td>".$p["Name"]."</td>";
            echo "<td>".$p["Address"]."</td>";
            echo "<td>".$p["Email"]."</td>";
            echo "<td>".$p["Phone"]."</td>";
            echo "<td>".$p["Website"]."</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
