 <?php


//One nice thing about traits is that you can combine multiple traits and when there are 
//methods with the same names, you can explicitly specify which trait’s functionality you wish 
//to use. Consider the following example:

 trait fileLogger
 {
  public function logmessage($message, $level='DEBUG')
  {
    // write $message to a log file
 }
 }
 trait sysLogger
 {
  public function logmessage($message, $level='ERROR')
  {
    // write $message to the syslog
 }
 }
 class fileStorage
 {
  use fileLogger, sysLogger
  {
    fileLogger::logmessage insteadof sysLogger;
    sysLogger::logmessage as private logsysmessage;
  }
  function store($data)
  {
    // ...
    $this->logmessage($message);
    $this->logsysmessage($message);
  }
 }


//We use the two different logging traits by listing them in the use clause. Because each of the 
//traits implements the same logmessage() method, we must specify which one to use. If you 
//don’t specify this, PHP will generate a fatal error as it will not be able to resolve the conflict.
// You can specify which one to use by using the insteadof keyword, as in the following example:
// fileLogger::logmessage insteadof sysLogger;


// This line explicitly tells PHP to use the logmessage() method from the fileLogger trait. 
//However, in this example, we’d also like access to the logmessage() method from the 
//sysLogger trait. In order to do so, we rename it using the as keyword, as follows:
// sysLogger::logmessage as private logsysmessage;

// This method will now be available as the logsysmessage() method. Note that in this 
//particular example, we actually also changed the visibility of the method. This is not required, 
//but is shown here so that you can see that this is possible.
// You can even take it a step further, and build traits that include or consist entirely of other 
//traits. This allows for true horizontal composability. To do this, include a use statement inside 
//a trait, just as you would inside a class.