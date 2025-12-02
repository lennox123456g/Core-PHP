<?php
//PHP allows for per-class constants. This constant can be used without your needing to 
//instantiate the class, as in this example:

//constant can be accessed using :: operator

 class Math 
{
   const pi = 3.14159;
 }
 echo "Math::pi = ".Math::pi;

//You can access the per-class constant by using the :: operator to specify the class the constant 
//belongs to, as done in this example