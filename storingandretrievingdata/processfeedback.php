<?php
  //create short variable names 
  $name = $_POST['name'];
  $email = $_POST['email'];
  $feedback = $_POST['feedback'];

  //set uyp some static information 
  $toadress = "feedback@example.com";
  $subject = "Feedcak from website";
  $mailcontent = "Customer name: ".filter_var($name)."\n".
                 "Customer email: ".$email."\n".
                 "Customer comments:\n".$feedback."\n";
  $fromadress ="From: webserver@example.com";
  //invoke the mail() function to send mail 
  mail($toaddress, $subject,$mailcontent,$fromadress)
?>

<!DOCTYPE html>
 <html>
  <head>
    <title>Bob's Auto Parts - Feedback Submitted</title>
  </head>
  <body>
    <h1>Feedback submitted</h1>
    <p>Your feedback has been sent.</p>
  </body>
 </html>