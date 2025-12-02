<?php



//Not so much used in phph but common in otehr languages
//It is an OVERLOADING METHOD  public function __call($method, $p)
 {
  if ($method == "display") {
    if (is_object($p[0])) {
        $this->displayObject($p[0]);
    } else if (is_array($p[0])) {
    $this->displayArray($p[0]);
    } else {
    $this->displayScalar($p[0]);
    }
  }
 }


//  To invoke this code, you would first instantiate the class containing this __call() method 
//(name it overload) and then invoke the display() method, as in this example:
 $ov = new overload;
 $ov->display(array(1, 2, 3));
 $ov->display('cat');

//The first call to display() invokes displayArray(), and the second invokes 
//displayScalar().
// Note that you do not need any underlying implementation of the display() method for this 
//code to work.