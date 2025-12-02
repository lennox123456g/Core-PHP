<?php

//CONTROLLING ACCES USING PRIVATE AND PUBLIC KEYWORDS 
//these are called acces MODIFIERS 


// The default option is public, meaning that if you do not specify an access modifier for
// an attribute or method, it will be public. Items that are public can be accessed from
// inside or outside the class.

// The private access modifier means that the marked item can be directly accessed only
// from inside the class. In most cases, you will want to make all class attributes private.
// You may also choose to make some methods private, for example, if they are utility
// functions for use inside the class only. Items that are private will not be inherited (more
// on this issue later in this chapter).

// The protected access modifier means that the marked item can be accessed only from
// inside the class. It also exists in any subclasses; again, we return to this issue when we
// discuss inheritance later in this chapter. For now, you can think of protected as being
// halfway in between private and public.

//example showing the iuse of private and public 
class classname{
    private $greeting = 'Hello';
    public function greet($name){
        echo "this->greeting, $name";
    }
}

//Here, each class member is prefaced with an access modifier to show whether it is private or 
//public. You could leave out the public keyword because it is the default, but the code is easier 
//to understand with it in if you are using the other modifiers.

//PRIVATE OPERATIONS CANNOT BE INHERITED 

//WRITING ACCESSOR FUNCTIONS 
//It is not generally a good idea to directly access attributes from outside a class. One of the 
//advantages of an object-oriented approach is that it encourages encapsulation. You can enforce 
//this with the use of __get and __set functions. If, instead of accessing the attributes of a class 
//directly, you make your attributes private or protected and write accessor functions, you can 
//make all your accesses through a single section of code. When you initially write your accessor 
//functions, they might look as follows:
 class classname5
 {
  private $attribute;
 
  function __get($name)
  {
    return $this->$name;
  }
  function __set ($name, $value)
  {
    $this->$name = $value;
  }
 }

//This code provides minimal functions to access the attribute named $attribute. The function 
//named __get() simply returns the value of $attribute, and the function named __set() 
//assigns a new value to $attribute.
// Note that __get() takes one parameter—the name of an attribute—and returns the value of 
//that attribute. Similarly, the __set() function takes two parameters: the name of an attribute 
//and the value you want to set it to.
// You do not directly call these functions. The double underscore in front of the name shows 
//that these functions have a special meaning in PHP, just like the __construct() and 
//__destruct() functions.

//How then do they work? If you instantiate the class
 $a = new classname();
// you can then use the __get() and __set() functions to check and set the value of any 
//attributes that are otherwise inaccessible. These functions will not be used, even if declared, 
//when accessing attributes declared to be public.
// If you type
 $a->attribute = 5;

//this statement implicitly calls the __set() function with the value of $name set to 
//“attribute”, and the value of $value set to 5. You need to write the __set() function to do 
//any error checking you require.
// The __get() function works in a similar way. If, in your code, you reference
 $a->attribute

// this expression implicitly calls the __get() function with the parameter $name set to 
//“attribute.” It is up to you to write the __get() function to return the value.
// At first glance, this code might seem to add little or no value. In its present form, this is 
//probably true, but the reason for providing accessor functions is simple: You then have only 
//one section of code that accesses that particular attribute.
// With only a single access point, you can implement validity checks to make sure that only 
//sensible data is being stored. If it occurs to you later that the value of $attribute should only 
// be between 0 and 100, you can add a few lines of code once and check before allowing changes. 
//You could change the __set() function as follows:
 function __set($name, $value)
 {
  if(($name=="attribute") && ($value >= 0) && ($value <= 100)) {
    $this->attribute = $value;
  }
 }

// With only a single access point, you are free to change the underlying implementation. If, for 
//some reason, you choose to change the way $this->attribute is stored, accessor functions 
//allow you to do this and change the code in only one place.
// You might decide that, instead of storing $this->attribute as a variable, you will retrieve 
//it from a database only when needed, calculate an up-to-date value every time it is requested, 
//infer a value from the values of other attributes, or encode the data as a smaller data type. 
//Whatever change you decide to make, you can simply modify the accessor functions. Other 
//sections of code will not be affected as long as you make the accessor functions still accept or 


//PROTECTED ATTIRBUTES ARE NOT VISIBLE OUTSIDE BUT CAN BE INJERITED 
