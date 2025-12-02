<?php

//TRimming th strings to remove extre whitespaces 
 $name = trim($_POST['name']);
 $email = trim($_POST['email']);
 $feedback = trim($_POST['feedback']);

//one can also use 
// ltrim() or rtrim()


//FILTER THE STRINGS 
//to avoid js ,html ad other fomats that my not be compartible with the destination 

//using  htmlspecialchars()  for filtering strings output to the browser 
// The htmlspecialchars() function converts characters that have a special meaning in HTML to their HTML entity 
//equivalent. 


// we are sending output to email. What do we need to take into 
//account here? We don’t care if the email contains HTML, so using the htmlspecialchars() 
function is not appropriate here.
// The main issue in email is that headers are separated by the character string \r\n (carriage 
return-line feed). We need to take care that user data we use in the email headers does not 
//contain these characters, or we run the risk of a set of attacks, called header injection. 
//(We discuss this in more detail in Part III.)
// As with many string processing problems, there are multiple ways to approach this. One way is 
//to use the str_replace() function, as follows:
 $mailcontent = "Customer name: ".str_replace("\r\n", "", $name)."\n".
                "Customer email: ".str_replace("\r\n", "",$email)."\n".
                "Customer comments:\n".str_replace("\r\n", "",$feedback)."\n";
// If you have more complicated matching or replacement rules, you can use the regular 
//expression functions described later in this chapter. In a simple case like this where you want to 
// replace one string with another, you should always use the str_replace() function. 
//We’ll discuss the str_replace() function in more detail later in this chapter.


// Using HTML Formatting: The nl2br() Function
// The nl2br() function takes a string as a parameter and replaces all the newlines in it with the 
//HTML <br/> tag. This capability is useful for echoing a long string to the browser. For example, 
//you can use this function to format the customer’s feedback to echo it back:
 <p>Your feedback (shown below) has been sent.</p>
 <p><?php echo nl2br(htmlspecialchars($feedback)); ?> </p>

// Remember that HTML disregards plain whitespace, so if you don’t filter this output through 
//nl2br(), it will appear on a single line (except for newlines forced by the browser window). 
//The result is illustrated in Figure 4.2.
// Notice that we first applied the htmlspecialchars() function and then the nl2br() 
//function. This is because if we did them in the opposite order, the <br/> tags inserted by 
//the nl2br() function would be translated into HTML entities by the htmlspecialchars() 
//function and hence would have no effect.


//ONE CAN LOOK INTO printf() and sprintf()
 printf ("Total amount of order is %.2f", $total);
 Given this formatting, and 12.4 stored in $total, this statement will print as 12.40.


 //CHECKING CASE OF STRINGS
strtoupper()
strtolower() 
ucfirst() Capitalizes first Feedback from  character of string 
//if it’s alphabetic
ucwords() // Capitalizes first Feedback 
//From  character of each word in the string that 
//begins with an  alphabetic character


//EXPLODE(), IMPLODE(), AND JOIN()

//EXPLOdee splits conetent and makes an array of the results 
// To get the domain name from the customer’s email address in the script, you can use the 
//following code:
 $email_array = explode('@', $email);

//This call to explode() splits the customer’s email address into two parts: the username, which 
//is stored in $email_array[0], and the domain name, which is stored in $email_array[1]. 
//Joining and Splitting Strings with String Functions
// Now you can test the domain name to determine the customer’s origin and then send the 
//feedback to the appropriate person:

if ($email_array[1] == "bigcustomer.com"){
    $toaddress = "bob@example.com";
} else {
    $toaddress = "feedback@example.com"
}

//If the domain is capitalized or mixed case, however, this approach will not work. You could 
//avoid this problem by first converting the domain to all uppercase or all lowercase and then 
//checking for a match, as follows:
if (strtolower($email_array[1]) == "bigcustomer.com") {
  $toaddress = "bob@example.com";
 } else {
  $toaddress = "feedback@example.com";
}

//You can reverse the effects of explode() by using either implode() or join(), which are 
//identical. For example,
$new_email = implode('@', $email_array);

//This statement takes the array elements from $email_array and joins them with the string 
//passed in the first parameter. The function call is similar to explode(), but the effect is the 
//opposite.

//STRTOK()
//strtok() is an alternative to explode aswell
//, strtok() gets pieces 
//(called tokens) from a string one at a time. strtok() is a useful alternative to using explode() 
//for processing words from a string one at a time.

 $token = strtok($feedback, " ");
 while ($token != "") {
  echo $token."<br />";
  $token = strtok(" ");
 }

//As usual, it’s a good idea to check that the customer actually typed some feedback in the form, 
//using, for example, the empty() function. We have omitted these checks for brevity.
//The preceding code prints each token from the customer’s feedback on a separate line and 
//loops until there are no more tokens.


//SUBSTR()  A STRONG ONE 
//If you call substr() with a negative start (only), you will get the string from the end of the 
//string minus start characters to the end of the string. For example,
$test = 'Your customer service is excellent';
 substr($test, -9);
 returns excellent.

