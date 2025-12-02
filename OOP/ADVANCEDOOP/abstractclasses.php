<?php

// PHP offers abstract classes, which cannot be instantiated, as well as abstract methods, which 
//provide the signature for a method but no implementation. For instance,
abstract operationX($param1, $param2);

// Any class that contains abstract methods must itself be abstract, as shown in this example:
// abstract class A
 {
  abstract function operationX($param1, $param2);
 }

// You can also declare an abstract class without any specifically abstract methods.
// The main use of abstract methods and classes is in a complex class hierarchy where you want 
//to make sure each subclass contains and overrides some particular method; this can also be 
//done with an interface.