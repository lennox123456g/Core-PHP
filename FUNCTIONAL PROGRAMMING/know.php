<?php

//fresh code is called green code 
//use require() and include()

//The file can contain anything you would normally have in a script including PHP statements, text, HTML 
//tags, PHP functions, or PHP classes


//The statements require() and include() are almost identical. The only difference between 
//them is that when they fail, the require() construct gives a fatal error, whereas the 
//include() construct gives only a warning.

//require_once nad include_once() to ensure no repeatition of reuses but ifon eis cautious us the basic ones 

//NOTE
//the php code in the required file is always read  whatever the kind of file 

//but NOte

// One issue to be aware of is that if files ending in .inc or some other nonstandard extension are 
//stored in the web document tree and users directly load them in the browser, they will be able 
//to see the code in plain text, including any passwords. It is therefore important to either store 
//included files outside the document tree or use the standard extension.

//the cade to be execured must always bee in php tags and  If you do not open a PHP tag, your 
//code will just be treated as text or HTML and will not be executed.


//gd the image manipulation library

//function names are not case sensitive 


//The functions built into PHP enable you to interact with files, use a database, create graphics, 
//and connect to other servers. However, in your career, you will often need to do something 
//that the language’s creators did not foresee.