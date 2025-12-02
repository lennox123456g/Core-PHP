<?php

 function create_table($data) {
  echo '<table>';
  reset($data);
  $value = current($data);
  while ($value) {
     echo "<tr><td>$value</td></tr>\n";
     $value = next($data);
  }
  echo '</table>';
 }


 //calling the function
  $my_data = ['First piece of data','Second piece of data','And the third'];

  create_table($my_data);

  //passing parameters helps you to get data outside the function 