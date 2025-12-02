<?php
// Controlling Visibility Through Inheritance with private 
//and protected
// You can use the access modifiers private and protected to control what is inherited. If an 
//attribute or method is specified as private, it will not be inherited. If an attribute or method 
//is specified as protected, it will not be visible outside the class (much like a private element) 
//but will be inherited.

class A {
    private function operation1(){
        echo "operation1 called ";
    }
    protected function operation2(){
        echo "operation2 called ";
    }
    public function operation3(){
        echo "operation3 called ";
    }
}

class B extends A { //B is a subclass of A
    function __construct(){
        $this->operation1(); //can be commented out for the rest to work 
        $this->operation2(); //the protected operation can onleny be called here in the child class and not out
        $this->operation2(); //the protected operation can onleny be called here in the child class and not out
    }
}

$b = new B;

$b->operation2(); //this causes an errror becase protected operations can only be called within the child class
$b->operation2(); //thios works becuase the opertaion is public 

//inherits from A. In the constructor of B, you then try to call the operations from the parent.
// The line
// $this->operation1();
// produces a fatal error as follows:
// Fatal error: Call to private method A::operation1() from context 'B'
// This example shows that private operations cannot be called from a child class.
// If you comment out this line, the other two function calls will work. The protected function 
//is inherited but can be used only from inside the child class, as done here. If you try adding the 
//line
// $b->operation2();
// to the bottom of the file, you will get the following error:
// Fatal error: Call to protected method A::operation2() from context ''
// However, you can call operation3() from outside the class, as follows:
// $b->operation3();
// You can make this call because it is declared as public