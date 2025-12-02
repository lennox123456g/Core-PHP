<?php

// PHP allows the use of the static keyword. It is applied to methods to allow them to be 
//called without instantiating the class. This is the method equivalent of the per-class constant 
//idea. For example, consider the Math class created in the preceding section. You could add a 
//squared() function to it and invoke it without instantiating the class as follows:
 class Math
 {
 static function squared($input)
 {
   return $input*$input;
 }
 }
 echo Math::squared(8);