<?php


//INHERITANCE 
// have some things in common. You could use a class vehicle to contain the things such as a 
//color attribute and a move operation that all vehicles have, and then let the car and bicycle 
//classes inherit from vehicle.
// You will hear subclass, derived class, and child used interchangeably. Similarly, you will hear 
//superclass and parent used interchangeably.
// With inheritance, you can build on and add to existing classes. From a simple base class, you 
//can derive more complex and specialized classes as the need arises. This capability makes your 
//code more reusable, which is one of the important advantages of an object-oriented approach.
// Using inheritance might save you work if operations can be written once in a superclass rather 
//than many times in separate subclasses. It might also allow you to more accurately model 
//real-world relationships. If a sentence about two classes makes sense with “is a” between the 
//classes, inheritance is probably appropriate. The sentence “a car is a vehicle” makes sense, 
//but the sentence “a vehicle is a car” does not make sense because not all vehicles are cars. 
//Therefore, car can inherit from vehicle.
//To specify that one class is a subclass of another we use extends 
//keyword 

//. The following code creates a class named B that inherits from some previously defined class named 
//A:

class B extends A{ //class B is  a subclass of A 
    public $attribute2;
    function operation2(){

    }

}

//if class A was declared as 
class A {
    public $attribute1;
    function operation1(){

    }
}

// all the following accesses to operations and attributes of an object of type B would be valid:
 $b = new B();
 $b->operation1(); //b accessing the operation in A 
 $b->attribute1 = 10;
 $b->operation2();
 $b->attribute2 = 10;


//Controlling Visibility Through Inheritance with private 
//and protected
// You can use the access modifiers private and protected to control what is inherited. If an 
//attribute or method is specified as private, it will not be inherited. If an attribute or method 
//is specified as protected, it will not be visible outside the class (much like a private element) 
//but will be inherited.