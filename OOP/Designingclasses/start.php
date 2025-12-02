<?php
//examples of classes Web development include pages, user interface components, 
//shopping carts, error handling, product categories, or customers.



//current page. You can use several techniques to discover this information. Here, you use the 
//string function strpos() to see whether the URL given is contained in one of the server set 
//variables. The statement strpos($_SERVER['PHP_SELF'], $url) returns a number if the 
//string in $url is inside the superglobal variable $_SERVER['PHP_SELF'] or false if it is not.