<?php

// The built-in function isset() tells you whether a variable has been created and given a value. 
//This code gives an error message and returns if either of the parameters has not been set with 
//a value. You test it by using !isset(), meaning “NOT isset(),” so the if statement can be 
//read as “if x is not set or if y is not set.” The function returns if either of these conditions is 
//true.

 function larger($x, $y){
  if ((!isset($x)) || (!isset($y))) {
    echo "This function requires two numbers.";
    return;
  }
  if ($x>=$y) {
    echo $x."<br/>";
  } else {
    echo $y."<br/>";
  }
 }

  If the return statement is executed, the subsequent lines of code in the function will be 
ignored. Program execution returns to the point at which the function was called. If both 
parameters are set, the function will echo the larger of the two.
 The output from the code
 $a = 1;
 $b = 2.5;
 $c = 1.9;
 larger($a, $b);
 larger($c, $a);
 larger($d, $a);
153 Using the return Keyword
 is as follows:
 2.5
 1.9
 Returning Values from Functions
 Exiting from a function is not the only reason to use return. Many functions use return 
 statements to communicate with the code that called them. Instead of echoing the result of the 
comparison in the larger() function, the function might have been more useful if it returned 
the answer. This way, the code that called the function can choose if and how to display or use 
it. The equivalent built-in function max() behaves in this way.
 You can write the larger() function as follows:
 function larger ($x, $y){
  if (!isset($x)||!isset($y)) {
    return false;
  } else if ($x>=$y) {
    return $x;
  } else {
    return $y;
  }
 }
// Here, the function returns the larger of the two values passed in. It returns an obviously differ
//ent value in the case of an error. If one of the numbers is missing, it returns false. (The only 
//caveat with this approach is that programmers calling the function must test the return type 
//with === to make sure that false is not confused with 0.)
// For comparison, the built-in function max() returns nothing if both variables are not set and, if 
//only one was set, returns that one.
// The code
 $a = 1;
 $b = 2.5;
 $c = 1.9;
 $d = NULL;
 echo larger($a, $b).'<br />';
 echo larger($c, $a).'<br />';
 echo larger($d, $a).'<br />';’;

// produces this output because $d is NULL and false is not visible:
// 2.5
// 1.9