<?php

//an array in ana array
 $products = array( array('TIR', 'Tires', 100 ),
             array('OIL', 'Oil', 10 ),
             array('SPK', 'Spark Plugs', 4 ) );


// To display the contents of this array, you could manually access each element in order like this:
 echo '|'.$products[0][0].'|'.$products[0][1].'|'.$products[0][2].'|<br />';
 echo '|'.$products[1][0].'|'.$products[1][1].'|'.$products[1][2].'|<br />';
 echo '|'.$products[2][0].'|'.$products[2][1].'|'.$products[2][2].'|<br />';

 //using a for loop 
 for ($row = 0; $row < 3; $row++) {
   for ($column = 0; $column < 3; $column++) {
        echo '|'.$products[$row][$column];
   }
   echo '|<br />';
 }

 ///we could  provide a description bit avoid calling column 1 ,etc 

 //SORT ARRAYS 
//sort() function 
$products = array('Tires', 'Oil', 'Spark Plugs');
sort($products); //this is alphabetical order

//numerical order 
$prices = array(100, 10, 4);
sort($prices);

//The function also has an optional second parameter. You may pass one of the constants 
//SORT_REGULAR (the default), SORT_NUMERIC, SORT_STRING, SORT_LOCALE_STRING, 
//SORT_NATURAL, SORT_FLAG_CASE. 


//ASORT() AND KSORT()
// If you are using an array with descriptive keys to store items and their prices, you need to use 
//different kinds of sort functions to keep keys and values together as they are sorted.
// The following code creates an array containing the three products and their associated prices 
//and then sorts the array into ascending price order:
 $prices = array('Tires'=>100, 'Oil'=>10, 'Spark Plugs'=>4);
 asort($prices);
// The function asort() orders the array according to the value of each element. In the array, the 
//values are the prices, and the keys are the textual descriptions. If, instead of sorting by price, 
//you want to sort by description, you can use ksort(), which sorts by key rather than value. 
//Sorting Multidimensional Arrays

// The following code results in the keys of the array being ordered alphabetically—Oil, Spark 
//Plugs, Tires:
 $prices = array('Tires'=>100, 'Oil'=>10, 'Spark Plugs'=>4);
 ksort($prices);

//ASCENDING ORDER SORTS 
//sort(), asort(), and ksort()

//DESCENDING ORDER SORTS 
rsort(), arsort(), and krsort()

//SORTING MULTIDIMENSIONAL ARRAYS 
array_multisort($products);
// As it turns out, this will sort our $products array by the first item in each array, using a regular 
//ascending sort, as follows:

//SORT_ASC or SORT_DESC  can be passed 

//one can do a user defined sort 
 function compare($x, $y) {
  if ($x[1] == $y[1]) {
    return 0;
  } else if ($x[1] < $y[1]) {
    return -1;
  } else {
    return 1;
  }
 }

 ///but u can use the usort to tell php how to compare the itmes 
 usort($products, 'compare');

// The u in usort() stands for user because this function requires a user-defined comparison 
//function. The uasort() and uksort() versions of asort and ksort also require user-defined 
//comparison functions.
// Similar to asort(), uasort() should be used when sorting a non-numerically indexed array 
//by value. Use asort if your values are simple numbers or text. Define a comparison function 
//and use uasort() if your values are more complicated objects such as arrays.
// Similar to ksort(), uksort() should be used when sorting a non-numerically indexed array 
//by key. Use ksort if your keys are simple numbers or text. Define a comparison function and 
//use uksort() if your keys are more complicated objects such as arrays.


//REVERSE USERSORT
// The functions sort(), asort(), and ksort() all have matching reverse sorts with an r in 
//the function name. The user-defined sorts do not have reverse variants, but you can sort a 
// multidimensional array into reverse order. Because you provide the comparison function, you 
//can write a comparison function that returns the opposite values. To sort into reverse order, the 
function needs to return 1 if $x is less than $y and -1 if $x is greater than $y. For example,
 function reverse_compare($x, $y) {
  if ($x[2] == $y[2]) {
    return 0;
  } else if ($x[2] < $y[2]) {
    return 1;
  } else {
    return -1;
  }
 }
// Calling usort($products, 'reverse_compare') would now result in the array being placed 
//in descending order by price.


//REORDEREING ARRAYS 

shuffle() function andomly reorders the elements of your array
array_reverse()  gives you a copy of your array with all the elements in reverse order.


//reverese arrays 
array_reverse()

//other methods to add a 1 element or remove 
array_push()
array_pop()

//counting elemens 
count()
sizeof()
array_count_values() , this function counts how many times each unique value occurs in the array named
//The function returns an associative array containing a frequency table. 
//This array contains all the unique values from $array as keys. Each key has a numeric value 
//that tells you how many times the corresponding key occurs in $array.
