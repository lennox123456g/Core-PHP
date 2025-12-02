<?php
  //create short variable names FOR THE DATA FROM USERS 
  $tireqty = (int) $_POST['tireqty'];
  $oilqty = (int) $_POST['oilqty'];
  $sparkqty = (int) $_POST['sparkqty'];
  $address = preg_replace('/\t|\R/',' ',$_POST['address']);
  $document_root = $_SERVER['DOCUMENT_ROOT'];
  $date = date('H:i, jS F Y');

?>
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
    echo "<p> processed at".date('H:i, jS F Y')."</p>";
    echo "<p>Your order is as follows: </p>";

    //intitialising 
    $totalqty = 0;
    $totalamount = 0.00;


    //constants 
    define('TIREPRICE',  100);
    define('SPARKPRICE',4);

    $totalqty = $tireqty + $oilqty + $sparkqty;
    echo "<p>Items ordered: ".$totalqty."<br/>";


    if ($totalqty == 0){
        echo "You didnot order anything on the Previous page!";
    } else {
        if ($tireqty > 0){
            echo htmlspecialchars($tireqty).'tires';
        }
        if ($oilqty > 0) {
             echo htmlspecialchars($oilqty).' bottles of oil';
        }
         if ($sparkqty > 0) {
            echo htmlspecialchars($sparkqty).' spark plugs<br />';
        }
    }

     $totalamount = $tireqty * TIREPRICE
                    + $oilqty * OILPRICE
                    + $sparkqty * SPARKPRICE;

    echo "Subtotal: $".number_format($totalamount,2)."<br />";

    $taxrate = 0.10;  // local sales tax is 10%
    $totalamount = $totalamount * (1 + $taxrate);
    echo "Total including tax: $".number_format($totalamount,2)."</p>";

    echo "<p>Address to ship to is ".htmlspecialchars($address)."</p>";
    $outputstring = $date."\t".$tireqty." tires \t".$oilqty." oil\t"
                    .$sparkqty." spark plugs\t\$".$totalamount
                    ."\t". $address."\n";
    
    // open file for appending
    @$fp = fopen("$document_root/../orders/orders.txt", 'ab');
    if (!$fp) {
        echo "<p><strong> Your order could not be processed at this time.
        Please try again later.</strong></p>";
        exit;
    }
    flock($fp, LOCK_EX);
    fwrite($fp, $outputstring, strlen($outputstring));
    flock($fp, LOCK_UN);
    fclose($fp);
    echo "<p>Order written.</p>";
 ?>
</body>
</html>