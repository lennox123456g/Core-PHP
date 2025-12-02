<?php

// Multiple inheritance can be extremely confusing from a maintenance perspective, and so 
//various mechanisms have been developed to exploit the advantages of multiple inheritance 
//without paying the maintenance cost.
// PHP supports two such mechanisms for multiple inheritance type functionality: interfaces and 
//traits.


//If you need to implement the functionality seen in instances of multiple inheritance, you can do 
//so in PHP through interfaces. They are seen as workarounds for multiple inheritance and are similar 
//to the interface implementation supported by other object-oriented languages, including Java.

//to the interface implementation supported by other object-oriented languages, including Java.
// The idea of an interface is that it specifies a set of functions that must be implemented in classes 
//that implement that interface. For instance, you might decide that you have a set of classes that 
//need to be able to display themselves. Instead of having a parent class with a display() function 
//that they all inherit from and override, you can implement an interface as follows:

//SO WE BASICALLY CREATE FUNCTIONS with TEH INTERFACE KEYWORD 
//AND use them in gwhiever class we want 

interface Displayable{
    function display();
}

//Nww using the interface 

class webPage implements Displayable{ //keyword implements
    function display(){
        //code goes here 
    }
}


//This example illustrates a roundabout kind of multiple inheritance because the webPage class 
//can inherit from one class and implement one or more interfaces.
// If you do not implement the methods specified in the interface (in this case, display()), 
//you will get a fatal error.