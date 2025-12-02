<?php

//Passing by Reference Versus Passing by Value

//by reference we use ann ampersand
 function increment(&$value, $amount = 1) {
  $value = $value + $amount;
 }
 //the final value in the function is used as the starting value of the 
 //function 
 
 //passing by valuw 
  function increment($value, $amount = 1) {

  $value = $value + $amount;
 }

// This code is of no use. The output from the following test code will be 10:
 $value = 10;
 increment ($value);
 echo $value;

// The contents of $value have not changed because of the scope rules. This code creates a 
//variable called $value, which contains 10. It then calls the function increment(). The 
//variable $value in the function is created when the function is called. One is added to it, so 
//the value of $value is 11 inside the function, until the function ends; then you return to the 
//code that called it. In this code, the variable $value is a different variable, with global scope, 
//and therefore unchanged.
// One way of overcoming this problem is to declare $value in the function as global, but this 
//means that to use this function, the variable that you wanted to increment would need to be 
//named $value. 