//Hypertext processor 

Building a website a
1.where to run your server //cloud/virtual private servers /actual hardware 
2.An operating system a
3.A programmin/Scripting  language A


Scalability
PHP has what Rasmus Lerdorf frequently refers to as a “shared-nothing” architecture. This 
means that you can effectively and cheaply implement horizontal scaling with large numbers 
of commodity servers.

It can be connected to almost all database systems A/lates models cpme built in with sqLite


It cames with a Datbase access Abstraction layer 
called PHP Database Objects PD0s,which allows consistent access and promotes secure coding practices.


//php code include php tags 
HTML 
WHITESpaes
php statements 
comments 

Php tags 0pxstart with an less than and end with a re gratere than 0pxtell the interpretere where the script strts and where
it ends 


XML style and the  short (SGML processing instruction) style 
<?php echo '<p>Order processed.</p>'; ?>


<? echo '<p>Order processed.</p>'; ?> works when you either need to enable the short_open_tag setting in your confi g fi le or
 compile PHP with short tags enabled


 PHP STATEMENTS 
//THE CHO CONSTRUCT passes  the string passed to it to the browser --
//it has a semi colon --semi colons seperate statements  in PHP --
echo'hello'; //how we print in php

WHITE SPACES
these are spacng chareacters like new lines , tabs 
but browsers ignore them an even the php engine ignres them --

//comments 
purpose of the code --
who edited   it --
the way they did
when it was last modified --

multi line /* */
single line //
single line but shell script syle   #


SERVER SIDE SCRIPTING LANGUAGES #
there main use in programming is to provide dynamic content to the site users 



php -S localhost:8000
//very  vitl in running php code betwenn an html file and php file that will receive the content 

//THE DATE FUNCTION #
 Using the date() Function
 The date() function expects the argument you pass it to be a format string, representing the 
style of output you would like. Each letter in the string represents one part of the date and 
time. H is the hour in a 24-hour format with leading zeros where required, i is the minutes 
with a leading zero where required, j is the day of the month without a leading zero, S 
represents the ordinal suffix (in this case th), and F is the full name of the month.

SETTING PHP VERsion 
put in php.ini file #


//FORM VARIABLES 
//Accessing the input fiels #
we use a dollar sign for VARIABLES
$_POST['tireqty']

Arrays that get data #  THEY ARE PART OF THE SUPERGLOBAL ARRAYS 
$_POST
$_GET
$_REQUEST  //this holds a combinatio of data sent via POST or GET 


 If the form was submitted via the POST method, the data entered in the tireqty box will be 
stored in $_POST['tireqty']. If the form was submitted via GET, the data will be in 
$_GET['tireqty']. In either case, the data will also be available in $_REQUEST['tireqty'].


..RSULTS OF A VAIABLE 
echo $tireqty



ECHPING OUT USER DATA 
 For now, it’s enough to know that you should echo out user data to the browser after passing 
it through a function called htmlspecialchars().

WE use the htmlspecialchars($tireqty) function
 echo htmlspecialchars($tireqty).' tires<br />';

 CONCATENATIO USING A DOT #
 variable passed via double quotation marks ,
 sows the value , but with single quotations #//it ges unaltered 

 NOTE #Remember the two kinds of strings mentioned already: ones with double quotation marks and 
ones with single quotation marks. PHP tries to evaluate strings in double quotation marks, 
resulting in the behavior shown earlier. Single-quoted strings are treated as true literals.


DATATTYPES
 #INTEGERS
 STRINGS #BOOLEANS 
 #ARRAYS 
 OBJECTS
FLOAT 
NULL #
RESIURCE
CALLABLE #

RESOURCES 
HAS BUILTING DATABASE FUNCTION #
these return the TYOE RESOURCE
they represent exterenal resources such as database connections  

 You will almost 
certainly not directly manipulate a resource variable, but frequently they are returned by 
functions and must be passed as parameters to other functions.

CALLABLES #
THESEare especially fuctions that are passed to other functions 


TYPE CASTING 
$totalqty = 0
$totalamount = (float)$totalqty
The second line means “Take the value stored in $totalqty, interpret it as a float, and store it 
in $totalamount.” The $totalamount variable will be of type float. The cast variable does not 
change types, so $totalqty remains of type integer.

VARIABLE VARIABLE #The second line means “Take the value stored in $totalqty, interpret it as a float, and store it 
in $totalamount.” The $totalamount variable will be of type float. The cast variable does not 
change types, so $totalqty remains of type integer.


CONSTANTS USING THE DEFINE FUNCTON 
THE NAMES of constants appear in uppercase 
define('TIREPRICE', 100);
define('OILPRICE', 10);
define('SPARKPRICE', 4);

using a constant 

echo TIREPRICE

One other difference between variables and constants is that constants can store only boolean, 
integer, float, or string data. These types are collectively known as scalar values


SCOPE #
super globals are isisble everywhere with in the script #
//Constants are also visible globally  inside and  outside functions #
Global variables declared in a script are visible throughout that script, but not inside
 functions.
Variables inside functions that are declared as global refer to the global variables of the
 same name.
Variables created inside functions and declared as static are invisible from outside the
 function but keep their value between one execution of the function and the next.
Variables created inside functions are local to the function and cease to exist when the
 function terminates


 THE SUPER GLOBALS 
 They are known as superglobals and can be seen everywhere, both inside and outside functions

$GLOBALS—An array of all global variables (Like the global keyword, this allows you to
 access global variables inside a function—for example, as $GLOBALS['myvariable'].)
$_SERVER—An array of server environment variables
$_GET—An array of variables passed to the script via the GET method
$_POST—An array of variables passed to the script via the POST method
$_COOKIE—An array of cookie variables
$_FILES—An array of variables related to file uploads
$_ENV—An array of environment variables
$_REQUEST—An array of all user input including the contents of input including
 $_GET, $_POST, and $_COOKIE (but not including $_FILES)

$_SESSION—An array of session variables

OPERATORS #
addition $a + $b
division $a / $b

storing the result exampl4 
$result = $a + $b;


CONCATENATION 
$a = "Bob's"
$b = "Auto Parts "
$result = $a.$b

 The $result variable now contains the string "Bob's Auto Parts".

 = is read as is set to 

combined asignment OPERATORS
$a += 5; which is equivalent to   $a = $a + 5;

$a += $b
$a %= $b
$a /= $b
$a *= $b
$a .= $b


PRE AND POST INCREMENT AND DECREMENT # Pre- and Post-Increment and Decrement
 The pre- and post-increment (++) and decrement (--) operators are similar to the += and -= 
operators, but with a couple of twists.
 All the increment operators have two effects: They increment and assign a value. Consider 
the following:
 $a=4;
 echo ++$a;
 The second line uses the pre-increment operator, so called because the ++ appears before the $a. 
This has the effect of first incrementing $a by 1 and second, returning the incremented value. 
In this case, $a is incremented to 5, and then the value 5 is returned and printed. The value of 
this whole expression is 5. (Notice that the actual value stored in $a is changed: It is not just 
returning $a + 1.)
 If the ++ is after the $a, however, you are using the post-increment operator. It has a different 
effect. Consider the following:
 $a=4;
 echo $a++;
Using Operators
 31
 In this case, the effects are reversed. That is, first, the value of $a is returned and printed, and 
second, it is incremented. The value of this whole expression is 4. This is the value that will be 
printed. However, the value of $a after this statement is executed is 5.
 As you can probably guess, the behavior is similar for the -- (decrement) operator. However, 
the value of $a is decremented instead of being incremented.


REFERENCE  OPERATAOR  & an ampersand
The reference operator (&, an ampersand) can be used in conjunction with assignment. 
Normally, when one variable is assigned to another, a copy is made of the first variable and 
stored elsewhere in memory.
 $a = 5;
 $b = $a;
 These code lines make a second copy of the value in $a and store it in $b. If you subsequently 
change the value of $a, $b will not change:
 $a = 7; // $b will still be 5

  You can avoid making a copy by using the reference operator. For example,
 $a = 5;
 $b = &$a;
 $a = 7; // $a and $b are now both 7
 References can be a bit tricky. Remember that a reference is like an alias rather than like a 
pointer. Both $a and $b point to the same piece of memory. You can change this by unsetting 
one of them as follows:
 unset($a);
 Unsetting does not change the value of $b (7) but does break the link between $a and the 
value 7 stored in memory.


EVALUATION 
 nonzero values evaluate to true and zero values to false. Say that you have initialized two 
variables as follows:
 $a = 5;
 $b = 7;
 If you then test $a = $b, the result will be true. Why? The value of $a = $b is the value 
assigned to the left side, which in this case is 7. Because 7 is a nonzero value, the expression 
evaluates to true. If you intended to test $a = = $b, which evaluates to false, you have 
introduced a logic error in your code that can be extremely difficult to find. Always check your 
use of these two operators and check that you have used the one you intended to use.

STRICT EQUALITY #. One to note is the identical operator (===), which returns true 
only if the two operands are both equal and of the same type. For example, 0=='0' will be 
true, but 0==='0' will not because one zero is an integer and the other zero is a string

== Equals Returns true if $a and $b have the same key and value pairs
=== identical
!== not Equals
!=== not identical

Logical operators #
and && (ampersand )
|| or 
! not 
, comma operator 

new and ->  //used to instantiate a class and access class members 


TERNARY OPERATOR (?:)
condition ? value if true : value if flase 
//his is similar to the if else statement 

//example #
($grade >= 50 ? 'passed' : 'failed ')

ERROR SUPRESSION 
 The Error Suppression Operator
 The error suppression operator (@) can be used in front of any expression—that is, anything 
that generates or has a value. For example,
 $a = @(57/0);
 Without the @ operator, this line generates a divide-by-zero warning. With the operator 
included, the error is suppressed.
 If you are suppressing warnings in this way, you need to write some error handling code to 
check when a warning has occurred. If you have PHP set up with the track_errors feature 
enabled in php.ini, the error message will be stored in the global variable $php_errormsg.


EXECUTION OPERATOR `` (THE BACK TICK )
PHP attempts to execute whatever is contained between the backticks as a command at the 
server’s command line. The value of the expression is the output of the command.


ARRAY OPERATORS 
=> ,ETC just like the previous 

TYPE OPERATOR #//INSTACE OF for OOP

MATH LIBRARY functions
number_format() function to format the totals as strings with two decimal 
places. 

//THE ORDER OF PRECEDENCE OF OPERATORS should be put into notice 


TYPE TESTING 
 is_array()—Checks whether the variable is an array
 is_double(), is_float(), is_real() (All the same function)—Checks whether
 the variable is a float
 is_long(), is_int(), is_integer() (All the same function)—Checks whether
 the variable is an integer
40
 Chapter 1  PHP Crash Course
 ■ is_string()—Checks whether the variable is a string
 ■ is_bool()—Checks whether the variable is a boolean
 ■ is_object()—Checks whether the variable is an object
 ■ is_resource()—Checks whether the variable is a resource
 ■ is_null()—Checks whether the variable is null
 ■ is_scalar()—Checks whether the variable is a scalar—that is, an integer, boolean,
 string, or float
 ■ is_numeric()—Checks whether the variable is any kind of number or a numeric string
 ■ is_callable()—Checks whether the variable is the name of a valid function


 TESTING VARIABLE STATUS USING ISSET() AND empty()
 # PHP has several functions for testing the status of a variable. The first is isset(), which has 
the following prototype:
 bool isset(mixed var[, mixed var[,...]])
 This function takes a variable name as an argument and returns true if it exists and false 
otherwise. You can also pass in a comma-separated list of variables, and isset() will return 
true if all the variables are set.
 You can wipe a variable out of existence by using its companion function, unset(), which has 
the following prototype:
 void unset(mixed var[, mixed var[,...]])
 This function gets rid of the variable it is passed.
 The empty() function checks to see whether a variable exists and has a nonempty, nonzero 
value; it returns true or false accordingly. It has the following prototype:
 bool empty(mixed var)
 Let’s look at an example using these three functions.
 Try adding the following code to your script temporarily:
 echo 'isset($tireqty): '.isset($tireqty).'<br />'; 
echo 'isset($nothere): '.isset($nothere).'<br />';
 echo 'empty($tireqty): '.empty($tireqty).'<br />';
 echo 'empty($nothere): '.empty($nothere).'<br />';
 Refresh the page to see the results.
 The variable $tireqty should return 1 (true) from isset() regardless of what value you 
entered in that form field and regardless of whether you entered a value at all. Whether it is 
empty() depends on what you entered in it.
Making Decisions with Conditionals
 41
 The variable $nothere does not exist, so it generates a blank (false) result from isset() and 
a 1 (true) result from empty().
 These functions are handy when you need to make sure that the user filled out the appropriate 


 CONTROL STRUCTURES #
 can be grouped into CONDITIONAL(branching) AND REPETITIVE(LOOPs)

 IF statement
 takes a parenthesis 
 if($totalqty == 0)
    echo 'You did not order anything on the previous page!<br />';

 more than one statement 
we introduce a code block
 if ($totalqty == 0) {
  echo '<p style="color:red">';
  echo 'You did not order anything on the previous page!';
  echo '</p>';
 }

 The three lines enclosed in curly braces are now a block of code. When the condition is true, 
all three lines are executed. When the condition is false, all three lines are ignored.

ELSE /ELSE IF /ELSEIF STATEMENT
 #The three lines enclosed in curly braces are now a block of code. When the condition is true, 
all three lines are executed. When the condition is false, all three lines are ignored.


SWITCH STATEMENT 
This HTML code adds a new form variable (called find) whose value will be 'a', 'b', 'c', or 
'd'. You could handle this new variable with a series of if and elseif statements like this:
 if ($find == "a") {
  echo "<p>Regular customer.</p>";
 } elseif ($find == "b") {
  echo "<p>Customer referred by TV advert.</p>";
 } elseif ($find == "c") {
  echo "<p>Customer referred by phone directory.</p>";
 } elseif ($find == "d") {
  echo "<p>Customer referred by word of mouth.</p>";
 } else {
  echo "<p>We do not know how this customer found us.</p>";
 }
 Alternatively, you could write a switch statement:
 switch($find) {
  case "a" :
    echo "<p>Regular customer.</p>";
    break;
  case "b" :
    echo "<p>Customer referred by TV advert.</p>";
    break;
  case "c" :
    echo "<p>Customer referred by phone directory.</p>";
    break;
  case "d" :
    echo "<p>Customer referred by word of mouth.</p>";
    break;
  default :
    echo "<p>We do not know how this customer found us.</p>";
    break;
 }

(Note that both of these examples assume you have extracted $find from the $_POST array.)
The switch statement behaves somewhat differently from an if or elseif statement. An if 
statement affects only one statement unless you deliberately use curly braces to create a block 
of statements. A switch statement behaves in the opposite way. When a case  statement in 
a switch is activated, PHP executes statements until it reaches a break statement. Without 
break statements, a switch would execute all the code following the case that was true. 
When a break statement is reached, the next line of code after the switch statement is 
executed.


WHILE LOOP #
You generally use a while loop when you don’t know how many iterations will be required to 
make the condition true. If you require a fixed number of iterations, consider using a for loop.
The basic structure of a while loop i

 while( condition ) expression;

  while ($num <= 5 ){
  echo $num."<br />";
  $num++;
 }

 FOR AND FOREACH #

  The way that you used the while loops in the preceding section is very common. You set a 
counter to begin with. Before each iteration, you test the counter in a condition. And at 
the end of each iteration, you modify the counter.
 You can write this style of loop in a more compact form by using a for loop. The basic 
structure of a for loop is
 for( expression1; condition; expression2)
  expression3;
 ■ expression1 is executed once at the start. Here, you usually set the initial value of a
 counter.
 The condition expression is tested before each iteration. If the expression returns false,
 iteration stops. Here, you usually test the counter against a limit.
 expression2 is executed at the end of each iteration. Here, you usually adjust the value
 of the counter.
 expression3 is executed once per iteration. This expression is usually a block of code
 and contains the bulk of the loop code.

 <?php
 for ($distance = 50; $distance <= 250; $distance += 50) {
  echo "<tr>
    <td style=\"text-align: right;\">".$distance."</td>
    <td style=\"text-align: right;\">".($distance / 10)."</td>
    </tr>\n";
 }
 ?>


 Both the while and for versions are functionally identical. The for loop is somewhat more 
compact, saving two lines.
 Both these loop types are equivalent; neither is better or worse than the other. In a given 
situation, you can use whichever you find more intuitive.


FOREACH IS SPECIFILALLY FOR WORKKING WITH ARRAYS 


THE DO WHILE LOOP //I DONT LIKE IT 


BREAING CODE #
break
existcontinue 


if($totalqty == 0){
    echo "You did not order anything on the previous page!<br />";
    exit;
}
The call to exit stops PHP from executing the remainder of the script.


ALTERNATIVRE Endif,,endfor


 For all the control structures we have looked at, there is an alternative form of syntax. 
It consists of replacing the opening brace ({) with a colon (:) and the closing brace with a new 
keyword, which will be endif, endswitch, endwhile, endfor, or endforeach, depending on 
which control structure is being used. No alternative syntax is available for do...while loops.

 For example, the code
 if ($totalqty == 0) {
  echo "You did not order anything on the previous page!<br />";
  exit;
 }
 could be converted to this alternative syntax using the keywords if and endif:
 if ($totalqty == 0) :
  echo "You did not order anything on the previous page!<br />";
  exit;
 endif; 
 