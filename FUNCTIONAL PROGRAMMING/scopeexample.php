<?php

 function sample() {
  echo 'inside the function, at first $var = '.$var.'<br />';
  $var = 2;
  echo 'then, inside the function, $var = '.$var.'<br />';
 }

 $var = 1;
 sample();
 echo 'outside the function, $var = '.$var.'<br />';
 

// The output from this code is as follows:
// inside the function, at first $var = 
//then, inside the function, $var = 2
// outside the function, $var = 1

// Functions are not executed until they are called, so the first statement executed is $var = 1;. 
//This statement creates a variable called $var, with global scope and the contents 1. The next 
//statement executed is a call to the function fn(). The lines inside the statement are executed in 
//order. The first line in the function refers to a variable named $var. When this line is executed 
//the function creates a new variable called $var, with function scope, and echoes it. This creates 
//the first line of actual output.
// The next line within the function sets the contents of $var to 2. Because you are inside the 
//function, this line changes the value of the local $var, not the global one. The second line of 
//output verifies that this change worked.
// The function is now finished, so the final line of the script is executed. This echo statement 
//demonstrates that the global variable’s value has not changed.


//.MAKING A VARIABLE IN A FUNCTION GLOBAL

//use the global keyword

 function globalising() {
  global $var;
  $var = 'contents';
  echo 'inside the function, $var = '.$var.'<br />';
 }
 globalising();
 echo 'outside the function, $var = '.$var

// In this example, the variable $var is explicitly defined as global, meaning that after the 
//function is called, the variable will exist outside the function as well. The output from this 
//script follows:
// inside the function, $var = contents
// outside the function, $var = contents 


// Note that the variable is in scope from the point in which the line global $var; is executed. 
//You could declare the function above or below where you call it. (Note that function scope is 
//quite different from variable scope.) The location of the function declaration is inconsequen
//tial; what is important is where you call the function and therefore execute the code within it.
// You can also use the global keyword at the top of a script when a variable is first used to 
//declare that it should be in scope throughout the script. This is possibly a more common use of 
//the global keyword.
// You can see from the preceding examples that it is perfectly legal to reuse a variable name for 
//a variable inside and outside a function without interference between the two. It is generally 
//a bad idea, however, because without carefully reading the code and thinking about scope, 
//people might assume that the variables are the same.