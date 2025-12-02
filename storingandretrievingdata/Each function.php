<?php
//the each() function returns the current element of an array 
// and maes the next element the curent one until the entire array is finished 


//it has numbereed location for storing the values 
//  The locations key and 0 contain 
//the key of the current element, and the locations value and 1 contain the value of the current 
//element. Although the one you choose makes no difference, we chose to use the named 
//locations rather than the numbered ones


//USING THE EACH CONSTRUCT 
while ($element = each($prices)){
    echo $element['key']."-". $element['value'];
}

//LISTING THEM USING LIST FUNCTION 

 while (list($product, $price) = each($prices)) {
  echo $product." – ".$price."<br />";
 }