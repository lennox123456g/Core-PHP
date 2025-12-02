 <?php
 $printer =  function($value){ echo "$value <br/>"; };
 $products = [ 'Tires' => 100,
 'Oil' => 10,
 'Spark Plugs' => 4 ];
 $markup = 0.20;
 $apply = function(&$val) use ($markup) {
 $val = $val * (1+$markup);
 };
 array_walk($products, $apply);
 array_walk($products, $printer);  


// n this example we are taking some of Bob’s products and putting up the prices. The products 
//are contained in an array called $products. To do this, we declare a closure that takes a value 
//and marks it up by the percentage specified in the $markup variable. If you look closely at the 
//closure definition, you will see the keyword use:
// $apply = function(&$val) use ($markup) {
// This is almost the opposite of the global keyword we discussed earlier; it says the variable in 
//global scope, $markup, should be available inside this anonymous function.
