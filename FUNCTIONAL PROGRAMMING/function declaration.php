<?php
 function my_function() {
  echo 'My function was called';
 }

 //note the fuction keyword 
//This function declaration begins with function so that human readers and the PHP parser 
//know that what follows is a user-defined function

//calling 5he function 
my_function();

//note tehat 

//Your function cannot have the same name as an existing function.
// Your function name can contain only letters, digits, and underscores.
// Your function name cannot begin with a digit.


//parameters 
//these allow  you to pass data into a function
 function create_table($data) {
  echo '<table>';
  reset($data);
  $value = current($data);
  while ($value) {
     echo "<tr><td>$value</td></tr>\n";
     $value = next($data);
  }
  echo '</table>';
 }