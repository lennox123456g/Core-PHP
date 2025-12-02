<?php

//Anonymous functions, also called closures, are, possibly obviously, functions without names. 
//They are most commonly used as callbacks, that is, as functions that are passed to other 
//functions.

//EXAMPLE
function my_print($value){
  echo "$value<br />";
 }
 array_walk($array, 'my_print');


 //AS A CLOSURE/ANONYMOUS FUNCTION
  array_walk($array, function($value){ echo "$value <br/>"; });

// You can also use a variable to hold a closure, as follows:
 $printer =  function($value){ echo "$value <br/>"; };

//Using this approach, we can reduce the array_walk() call to this:
 array_walk($array, $printer);