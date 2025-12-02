<?php
//In this chapter, we have shown a subclass declaring new attributes and operations. It is also 
//valid and sometimes useful to redeclare the same attributes and operations. You might do 
//this to give an attribute in the subclass a different default value to the same attribute in its 
//superclass or to give an operation in the subclass different functionality to the same operation 
//in its superclass. This action is called overriding.


 class A
 {
  public $attribute = 'default value';

  function operation()
  {
    echo 'Something<br />';
    echo 'The value of $attribute is '. $this->attribute.'<br />';
  }
 }

// If you want to alter the default value of $attribute and provide new functionality for 
//operation(), you can create the following class B, which overrides $attribute and 
//operation():

 class B extends A
 {
  public $attribute = 'different value';
  function operation()
  {
    echo 'Something else<br />';
    echo 'The value of $attribute is '. $this->attribute.'<br />';
  }
 }

//Declaring B does not affect the original definition of A. Now consider the following two lines 
//of code:

 $a = new A();
 $a->operation();
// These lines create an object of type A and call its operation() function. This produces
// Something
// The value of $attribute is default value

// proving that creating B has not altered A. If you create an object of type B, you will get differ
//ent output.
// This code
 $b = new B();
 $b->operation();

// produces Something else
// The value of $attribute is different value

// In the same way that providing new attributes or operations in a subclass does not affect the 
//superclass, overriding attributes or operations in a subclass does not affect the superclass.
// A subclass will inherit all the attributes and operations of its superclass, unless you provide 
//replacements. If you provide a replacement definition, it takes precedence and overrides the 
//original definition.


///PARENT KEYWORD
//The parent keyword allows you to call the original version of the operation in the parent class. 
//For example, to call A::operation from within class B, you would use

 parent::operation();

// The output produced is, however, different. Although you call the operation from the parent 
//class, PHP uses the attribute values from the current class. Hence, you get the following output:
// Something
// The value of $attribute is different value

// Inheritance can be many layers deep. You can declare a class imaginatively called C that 
//extends B and therefore inherits features from B and from B’s parent, A. The class C can again 
//choose which attributes and operations from its parents to override and replace.
