<?php

//PHP uses the keyword final. When you use this keyword in front of a function declaration, 
//that function cannot be overridden in any subclasses. For example, you can add it to class A in 
//the previous example, as follows:

class A
 {
  public $attribute = 'default value';
  final function operation()
  {
    echo 'Something<br />';
    echo 'The value of $attribute is '. $this->attribute.'<br />';
  }
 }


//Using this approach prevents you from overriding operation() in class B. If you attempt to do 
//so, you will get the following error:
// Fatal error: Cannot override final method A::operation()
// You can also use the final keyword to prevent a class from being subclassed at all. To prevent 
//class A from being subclassed, you can add it as follows:


//FOR A CLASS 
final class A
 {...}

// If you then try to inherit from A, you will get an error similar to
// Fatal error: Class B may not inherit from final class (A)