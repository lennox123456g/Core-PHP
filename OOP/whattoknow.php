<?php

//an object coukd be a customer or a desk or anything that exists in software 
//such as text inout or a file 

//Attributes are the the variables or properties  that relate to the object 

//operation smean methods of that object that it performs to modify itslef or fro external effect 


//THE MAIN ADVATAGE FOR OOP IS DATAENCAPSULATYION (data hiding)

//accessing the objects data is only available via the objects interactions(interface

//OOP helps reduce comlexity in complex projects 
//increase reusability  and thereby reduce maintainance costs


//AN object is a unique and identifiable collection of stored data  and operations that opertae  on the stored data 

//Objects have classes, classess represent a set of objects that 
//might vary from individual to individual 

//a class contains objects with same operations behaving in the same way  and same attributes 
//reprsenting the a same things , although the attribute values  vary from object to object 

// You can think of the noun bicycle as a class of objects describing many distinct bicycles with 
//many common features or attributes—such as two wheels, a color, and a size—and operations, 
//such as move.

//THE BICYCLE EXAMPLE 
// My own bicycle can be thought of as an object that fits into the class bicycle. It has all the 
//common features of all bicycles, including a move operation that behaves the same as most 
//other bicycles move—even if it is used more rarely. My bicycle’s attributes have unique values 
//because my bicycle is green, and not all bicycles are that color.


//POLYMORPHISM


//Polymorphism
// An object-oriented programming language must support polymorphism, which means that 
//different classes can have different behaviors for the same operation. If, for instance, you have 
//a class car and a class bicycle, each can have different move operations. For real-world objects, 
//this would rarely be a problem. Bicycles are not likely to become confused and start using a 
//car’s move operation instead. However, a programming language does not possess the common 
//sense of the real world, so the language must support polymorphism to know which move 
//operation to use on a particular object.
// Polymorphism is more a characteristic of behaviors than it is of objects. In PHP, only member 
//functions of a class can be polymorphic. A real-world comparison is that of verbs in natural 
//languages, which are equivalent to member functions. Consider the ways a bicycle can be used 
//in real life. You can clean it, move it, disassemble it, repair it, or paint it, among other things.
// These verbs describe generic actions because you don’t know what kind of object is being acted 
//on. (This type of abstraction of objects and actions is one of the distinguishing characteristics 
//of human intelligence.)
// For example, moving a bicycle requires completely different actions from those required for 
//moving a car, even though the concepts are similar. The verb move can be associated with a 
//particular set of actions only after the object acted on is made known.


// Inheritance
// Inheritance allows you to create a hierarchical relationship between classes using subclasses. 
//A subclass inherits attributes and operations from its superclass. For example, car and bicycle 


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

//use keyword class 


//ATTRIBUTES 
//these are declared with in the class definition 
//as variables 
//we use keywords like public , private  or protected 

class classname{
    public $attribute1;
    public $attribute2;
}//this has two public attributes 


//Operations 
//We cretae operations by declaring function with in 
//the class defiition 
//The operation operation1() takes no parameters, and operation2() takes two parameters:

class classname1 {
    function operation1 (){
      //took no prameter 
    }
    function operation2 ( $param1, $param2){
     //toook two parameters 
    }
}

//constructo
//Its like other operations but with a special __construct() keyword
//Although you can manually call the constructor, its main purpose is to 
//be called automatically when an object is created. The following code declares a class with a 
//constructor:

class classname2{
    function __construct($param)  {///automatically cladde they are like initialisers

    }
}

//FUNCTION OVERLOADIING
//PHP supports function overloading within classes, which means that you can provide more 
//than one function with the same name and different numbers or types of parameters. (This 
//feature is supported in many OO languages.) We discuss this later in this chapter

// Destructors
// The opposite of a constructor is a destructor. They allow you to have some functionality that 
//will be executed just before a class is destroyed, which will occur automatically when all 
//references to a class have been unset or fallen out of scope.
// Similar to the way constructors are named, the destructor for a class must be named 
//__destruct(). Destructors cannot take parameters.

class classname3{
    function __destruct()  {///automatically cladde they are like initialisers

    }
}


//INSTANTIATING A CLASS 
//after creating a clss ,you need to craete ann object (a particular individual that is a member of the class -to work with )
//this is known as creating an instance of a clas s
//create an object using the new keyword 
// When you do so, you need to specify 
//what class your object will be an instance of and provide any parameters required by the 
//constructor

//THE CLASS AND A CONSTRUCTOR 
class classname4{
    function __construct($param){
        echo "Constructor called with parameter ".$param." <br/>";
    }//the constructor 
}

//creating the objects

$a = new classname4("First");
$b = new classname4("Second");

//Because the constructor is called each time you create an object, this code produces the 
//following output:
// Constructor called with parameter First
// Constructor called with parameter Second
// If you attempt to create an object like this:
 $c = new classname();

// you will get a warning, as follows:
// Warning: Missing argument 1 for classname::__construct(), called in /var/www/pmwd5e/
// chapter06/testclass.php on line 16 and defined in /var/www/pmwd5e/chapter06/testclass
// .php on line 8
// Notice: Undefined variable: param in /var/www/pmwd5e/chapter06/testclass.php on line 10
// Constructor called with parameter 

//REGARDLESS A BIG NOTE 
//Note that after the warning and notice, the object is still created, without a value in the parameter.

//THIS KEYWORD IN CLASSES 
//THIS IS A SPECIAL POINTER WITHIN A CLASS 
// If an attribute of your 
//current class is called $attribute, you refer to it as $this->attribute when either setting or 
//accessing the variable from an operation within the class.

//IT IS USED WHEN SETTING OR ACCESSING AN ATTRIBUTE/VARIABLE FROM AN OPERATION WITHIN A CLASS 


//example setting and getting 
class classname5{
    public $attribute; //variable/attribute
    function operation($param){//operation
        $this -> attribute = $param;//setting
        echo $this -> attribute; //getting 
    }
}

//ACCESSING ATTRIBUTES 
class classname6
 {
  public $attributes; //variable
 }
 $a = new classname(); //object
 $a->attributes = "value"; //setting
 echo $a->attributes; //getting
 //but this is example is not restriceted so the variabkle can be accessed from outside the class 


 //CALLIG OPERATIONS in te same way 
 class classname7 {
    function operation2(){
        //operation
    }
    function operation3($param1,$param2){
        //operation
    }
 }

 //CREATING AN object for the calss
$a = new classname7();


//You then call operations the same way that you call other functions: by using their name and 
//placing any parameters that they need in brackets. Because these operations belong to an object 
//rather than normal functions, you need to specify to which object they belong. The object 
//name is used in the same way as you would use it to access an object’s attributes, as follows:
 $a->operation2();
 $a->operation3(12, "test");

// If the operations return something, you can capture that return data as follows:
 $x = $a->operation2();
 $y = $a->operation3(12, "test");
