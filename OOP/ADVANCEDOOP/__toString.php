<?php
 class Printable
 {
  public $testone;
  public $testtwo;
  public function __toString()
  {
    return(var_export($this, TRUE));
  }
 }
// (The var_export() function prints out all the attribute values in the class.