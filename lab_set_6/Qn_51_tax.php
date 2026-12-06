
<?php
$error="";
if($_SERVER['REQUEST_METHOD']=='POST'){

    $income=$_POST['income'];

    if($income=="" || !is_numeric($income) || $income<0){
        $error="Enter valid annual taxable income.";
    }
    else{
        $income=(float)$income;

        $slab1=min($income,1000000);
        $tax1=$slab1*1/100;

        $slab2=max(0,min($income-1000000,500000));
        $tax2=$slab2*10/100;

        $slab3=max(0,min($income-1500000,1000000));
        $tax3=$slab3*20/100;

        $slab4=max(0,min($income-2500000,1500000));
        $tax4=$slab4*27/100;

        $slab5=max(0,$income-4000000);
        $tax5=$slab5*29/100;

        $total=$tax1+$tax2+$tax3+$tax4+$tax5;
        $net=$income-$total;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Income Tax Calculator</title>
</head>
<body>

<h2>Annual Income Tax Calculator</h2>

<form method="POST">
    Annual Taxable Income:
    <input type="number" name="income" min="0" step="0.01" required>
    <br><br>
    <input type="submit" value="Calculate Tax">
</form>

<?php
if($error!=""){
    echo "<p style='color:red;'>$error</p>";
}

if(isset($total)){
    echo "<h3>Tax Calculation Details</h3>";

    echo "Annual Taxable Income: Rs. ".number_format($income,2)."<br><br>";

    echo "First Rs. 10,00,000 at 1%: Rs. ".number_format($tax1,2)."<br>";
    echo "Next Rs. 5,00,000 at 10%: Rs. ".number_format($tax2,2)."<br>";
    echo "Next Rs. 10,00,000 at 20%: Rs. ".number_format($tax3,2)."<br>";
    echo "Next Rs. 15,00,000 at 27%: Rs. ".number_format($tax4,2)."<br>";
    echo "Above Rs. 40,00,000 at 29%: Rs. ".number_format($tax5,2)."<br><br>";

    echo "Total Tax Payable: Rs. ".number_format($total,2)."<br>";
    echo "Net Income After Tax: Rs. ".number_format($net,2);
}
?>

</body>
</html>
