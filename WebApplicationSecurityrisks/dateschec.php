<?php 

$mmddyy = explode('/', $_POST['departure_date']);
  if (count($mmddyy) != 3)
  {
    echo "ERROR: Invalid Date specified!";
    exit;
  }
  // handle years like 02 or 95
  if ((int)$mmddyy[2] < 100)
  {
    if ((int)$mmddyy[2] > 50) {
 $mmddyy[2] = (int)$mmddyy[2] + 1900;
    } else if ((int)$mmddyy[2] >= 0) {
 $mmddyy[2] = (int)$mmddyy[2] + 2000;
    }
    // else it's < 0 and checkdate will catch it
  }
  if (!checkdate($mmddyy[0], $mmddyy[1], $mmddyy[2]))
  {
    echo "ERROR: Invalid Date specified!";
    exit;
  }   

//By taking the time to filter and validate the input, not only can we help ourselves out for 
//natural error-checking that we should be doing in the first place (such as verifying whether a 
//departure date for a plane ticket is a valid date), but we can also help improve the security of 
//our system.