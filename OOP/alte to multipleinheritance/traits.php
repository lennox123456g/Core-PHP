<?php
//Traits are a way to get the best aspects of multiple inheritance without the associated pain. In 
//a trait, you can group together functionality that may be reused in multiple classes. A class can 
//combine multiple traits, and traits can inherit from one another. Traits are an excellent set of 
//building blocks for code re-use.

//The key difference between interfaces and traits is that traits include an implementation, as 
//opposed to merely specifying an interface that must be implemented.

//You create a trait the same way as a class, but using the keyword trait instead, for example,

trait logger {
    public function logmessage($message, $level = 'DEBUG'){
        //write message to a log
    }

}

//To use the trait 
class fileStorage{
    use logger;
    function store($data){
        //..
        $this->logmessage($msg);
    }
}


//when traits can be overridden 
// The fileStorage class could override the logmessage() method by declaring its own, 
//if needed.  However, you should note that if the fileStorage class had inherited a 
//logmessage() method from a parent, by default the trait logmessage() method would 
// override it. That is, a trait’s methods override inherited methods, but the current’s class 
//methods override a trait’s methods.