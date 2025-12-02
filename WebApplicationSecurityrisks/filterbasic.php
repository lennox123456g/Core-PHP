<?php

 $number_of_nights = (int)$_POST['num_nights'];
  if ($number_of_nights == 0)
  {
    echo "ERROR: Invalid number of nights for the room!";
    exit;
  }
