<?php
// Additionally, you can use class type hinting. Normally, when you pass a parameter to a function 
//in PHP, you do not pass the type of that parameter. With class type hinting, you can specify the 
//type of class that ought to be passed in, and if that is not the type actually passed in, an error 
//will be triggered. The type checking is equivalent to instanceof. For example, consider the 
//following function:
 function check_hint(B $someclass)
 {
  //...
 }
 
 //This example suggests that $someclass needs to be an instance of class B. If you then pass in 
//an instance of class A as
check_hint($a);
// you will get the following fatal error:
// Fatal error: Argument 1 must be an instance of B