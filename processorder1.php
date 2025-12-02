<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bob's Auto Parts - Order Results</title>
</head>
<body>
    <h1>Bob's Auto Parts</h1>
    <h2>Order Results</h2>
    
    <?php
        
        // Get the form data
        $tireqty = $_POST['tireqty'];
        $oilqty = $_POST['oilqty'];
        $sparkqty = $_POST['sparkqty'];
        
        echo '<p>Order processed.</p>';
        echo '<p>Your order is as follows:</p>';
        echo '<ul>';
        echo '<li>'.htmlspecialchars($tireqty).' tires</li>';
        echo '<li>'.htmlspecialchars($oilqty).' bottles of oil</li>';
        echo '<li>'.htmlspecialchars($sparkqty).' spark plugs</li>';
        echo '</ul>';
        
        define('TIREPRICE', 100);
        define('OILPRICE', 10);
        define('SPARKPRICE', 4);


        $totalamount = $tireqty * TIREPRICE
                        + $oilqty * OILPRICE
                        + $sparkqty * SPARKPRICE;
        echo "Subtotal: $".number_format($totalamount,2)."<br />";

        $totalqty = 0;
        $totalqty = $tireqty + $oilqty + $sparkqty;
        echo '<p>Items ordered: '.$totalqty.'</p>';

        $taxrate = 0.10;  // local sales tax is 10%
        $totalamount = $totalamount * (1 + $taxrate);
        echo "Total including tax: $".number_format($totalamount,2)."</p>";
        
        echo '<p>Order processed at '.date('H:i, jS F Y').'</p>';
    ?>
</body>
</html>