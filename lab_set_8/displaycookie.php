<html>
<head>
    <title>Display Cookie</title>
</head>
<body>

<h1>Stored Cookie Value</h1>

<?php
if(isset($_COOKIE['username'])){
    echo "Welcome ".$_COOKIE['username'];
}
else{
    echo "Cookie not found";
}
?>

</body>
</html>