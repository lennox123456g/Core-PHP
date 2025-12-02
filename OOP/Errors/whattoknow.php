<?php
//cIn exceptions code is executed insidethe try block 

try {
    //code goes here 
}

//in php if something goes wrong inside a try block ,
//an exception must be throen manually 

throw new Exception($message, $code);
//keyword throw triggers the exception handling  mechanism

//it expects to receive an object

// You can have more than one catch block associated with a single try block. Using more than 
//one would make sense if each catch block is waiting to catch a different type of exception. For 
//example, if you want to catch exceptions of the Exception class, your catch block might look 
//like this:
catch (Exception $e)
 {
  // handle exception
 }


 try {
  // do something, maybe throw some exceptions
 } catch (Exception $e) {
  // handle exception
 } finally {
  echo 'Always runs!';
 }


  try  {
  throw new Exception("A terrible error has occurred", 42);
 }
 catch (Exception $e) {
  echo "Exception ". $e->getCode(). ": ". $e->getMessage()."<br />".
  " in ". $e->getFile(). " on line ". $e->getLine(). "<br />";
 }

  PHP has a built-in class called Exception. The constructor takes three optional parameters, as 
we discussed previously: an error message, an error code, and a previous exception.
 In addition to the constructor, this class comes with the following built-in methods:
 getCode()—Returns the code as passed to the constructor
 getMessage()—Returns the message as passed to the constructor
 ■
202 Chapter 7  Error and Exception Handling
 ■ getFile()—Returns the full path to the code file where the exception was raised
 ■ getLine()—Returns the line number in the code file where the exception was raised
 ■ getTrace()—Returns an array containing a backtrace where the exception was raised
 ■ getTraceAsString()—Returns the same information as getTrace, formatted as a string
 ■ getPrevious()—Returns the previous exception (from the third parameter to the
 constructor)
 ■ __toString()—Allows you to simply echo an Exception object, giving all the
 information from the above methods
 You can see that we used the first four of these methods in Listing 7.1. You could obtain the 
same information (plus the backtrace) by executing
 echo $e;
 A backtrace shows which functions were executing at the time the exception was raised.

 //here we are passing instances of the Base Exception class 
//http://php.net/manual/en/language.exceptions.extending.php, i

 class Exception
 {
    protected $message = 'Unknown exception';   // exception message
    private   $string;                          // __toString cache
    protected $code = 0;                        // user defined exception code
    protected $file;                            // source filename of exception
    protected $line;                            // source line of exception
    private   $trace;                           // backtrace
    private   $previous;                        //  previous exception if nested exception
    public function __construct($message = null, $code = 0, Exception $previous = null);
    final private function __clone();           // Inhibits cloning of exceptions.
    final public  function getMessage();        // message of exception
    final public  function getCode();           // code of exception
    final public  function getFile();           // source filename
    final public  function getLine();           // source line
    final public  function getTrace();          // an array of the backtrace()
    final public  function getPrevious();       // previous exception
    final public  function getTraceAsString();  // formatted string of trace
    /* Overrideable */
    public function __toString();               // formatted string for display
 }

//A USSER defined exception example 
 class myException extends Exception
 {
  function __toString() 
  {
 return "<strong>Exception ".$this->getCode()
 ."</strong>: ".$this->getMessage()."<br />"
 ."in ".$this->getFile()." on line ".$this->getLine()."<br/>";
   }
 }
 try
 {
  throw new myException("A terrible error has occurred", 42);
 }
 catch (myException $m)
 {
   echo $m;
 }

// In this code, you declare a new exception class, called myException, that extends the basic 
//Exception class. The difference between this class and the Exception class is that you override 
//the __toString() method to provide a “pretty” way of printing the exception

//@
// In Listing 7.5, notice how the call to fopen() is still prefaced with the @ error  suppression 
//operator. If it fails, PHP will issue a warning that may or may not be reported or logged 
//depending on the error reporting settings in php.ini. These settings are discussed at length in 
//Chapter 26, but you need