CAN store on flat files or in a Database #

fopen() function  is used to open files 


//FILES 
open a file 
write to a file 
writing  on a file on a system that differentiates between binary and text files.

the fopen() function supports all these alternatives 

writing an order to oerder.txt file #
$fp = fopen("$document_root/../orders/orders.txt",'w');

//takes three to 4 parameters but we can use 2 as above #
file you want to open

we used a shoter name of e $_SERVER['DOCUMENT_ROOT']  built in variable 

 This variable points at the base of the document tree on your web server. This code line uses 
.. to mean “the parent directory of the document root directory.” This directory is outside 
the document tree, for security reasons. In this case, we do not want this file to be web acces
sible except through the interface that we provide. This path is called a relative path because it 
describes a position in the file system relative to the document root.

 As with the short names given form variables, you need the following line at the start of your 
script
 $document_root = $_SERVER['DOCUMENT_ROOT'];

 fopen()  this is file mode,, this specifies what yopu do with a file #

 r read a file  from start of line
 r+ read and write  from start of line 
 w write  if exists delete and create new 
 w + read and write #
 x Cautious write   Open the file for writing, beginning from the start of the file. If the file 
already exists, it will not be opened, fopen() will return false, and PHP 
will generate a warning.
x+ Cautious write  Open the file for writing and reading, beginning from the start of the file. 
If the file already exists, it will not be opened, fopen() will return false, 
and PHP will generate a warning.
a append 
a+ append ,if no exist create 
t text #
b binary mode 
Used in conjunction with one of the other modes. You might want to use 
this mode if your file system differentiates between binary and text files. 
Windows systems differentiate; Unix systems do not. The PHP developers 
recommend you always use this option for maximum portability. It is the 
default mode.

BINARY AND APPEND MODE TOGETHER 
$fp = fopen("$document_root/../orders/orders.html")

THIRD PARAMETER  fpor directory naem 
Can be used to search include_path set in php configuration 
 If you want to do this, set this parameter to true. If you tell PHP to search 
the include_path, you do not need to provide a directory name or path:
 $fp = fopen('orders.txt', 'ab', true);

  $fp = fopen('orders.txt', 'ab', true);

  OPENING FILES VIA FTP AND HTTP 
  disable through  by turning off the 
allow_url_fopen directive in the php.ini file


//DOCUMENTS ACCESED ON THE WEB SHOULD NOT BE WRITABLE #
//BUT ALSO THEY CAN BE MADE GROUP WRITABLE 
 mkdir path/to/orders
 chgrp apache path/to/orders

 CUSTOM ERROR MESSAGE USING ERROR SURPRESSOR 
@$fp = fopen("$document_root/../orders/orders.txt", 'ab');
if (!$fp){
  echo "<p><strong> Your order could not be processed at this time.  "
  .Please try again later.</strong></p></body></html>";
  exit;

 }

The @ symbol in front of the call to fopen() tells PHP to suppress any errors resulting from the 
function call. Usually, it’s a good idea to know when things go wrong, but in this case we’re 
going to deal with that problem elsewhere.
 You can also write this line as follows:
 $fp = @fopen("$document_root/../orders/orders.txt", 'a');
 Using this method tends to make it less obvious that you are using the error suppression 
operator, so it may make your code harder to debug



WRITING A FILE 
fwrite() function or 
fputs() function which is an alias of fwrite()

fwrite($fp, $outputstring);
This function call tells PHP to write the string stored in $outputstring to the file pointed to 
by $fp.

sometimes we can use  file_put_contents() function. 


fwrite()
 The function fwrite() actually takes three parameters, but the third one is optional. 
The prototype for fwrite() is
 int fwrite ( resource handle, string [, int length])


Normal use #
fwrite($fp, $outputstring,strlen($outputstring))

FILE FORMATTING 
tab charactyer "\t"$outputstring = $date.'\t'.$tireqty.' tires \t'.$oilqty.' oil\t'
 .$sparkqty.' spark plug


 CLOSING A FILE 
 fclose($fp)


 FILE END OF FILE # The feof() function takes a file handle as its single parameter. It returns true if the file 
pointer is at the end of the file. Although the name might seem strange, you can remember it 
easily if you know that feof stands for File End Of File.
 In this case (and generally when reading from a file), you read from the file until EOF is 
reached.

 Reading a Line at a Time: fgets(), fgetss(), 
and fgetcsv()
 In this example, you use the fgets() function to read from the file:
 $order= fgets($fp);
 This function reads one line at a time from a file. In this case, it reads until it encounters a 
newline character (\n) or EOF.
 You can use many different functions to read from files. The fgets() function, for example, 
is useful whe


 Reading the Whole File: readfile(), fpassthru(), 
file(), and file_get_contents()
 Instead of reading from a file a line at a time, you can read the whole file in one go. Here are 
four different ways you can do this.
 The first uses readfile(). You can replace almost the entire script you wrote previously with 
one line:
 readfile("$document_root/../orders/orders.txt");
 A call to the readfile() function opens the file, echoes the content to standard output (the 
browser), and then closes the file. The prototype for readfile() is
 int readfile(string filename, [bool use_include_path[, resource context]] );
 The optional second parameter specifies whether PHP should look for the file in the 
include_path and operates the same way as in fopen(). The optional context parameter is 
used only when files are opened remotely via, for example, HTTP; we cover such usage in more 
detail in Chapter 18. The function returns the total number of bytes read from the file.
 Second, you can use fpassthru(). To do so, you need to open the file using fopen() first. 
You can then pass the file pointer as an argument to fpassthru(), which dumps the contents 
of the file from the pointer’s position onward to standard output. It closes the file when it is 
finished.

You can use fpassthru() as follows:
 $fp = fopen("$document_root/../orders/orders.txt", 'rb');
 fpassthru($fp);
 The function fpassthru() returns true if the read is successful and false otherwise.
 The third option for reading the whole file is using the file() function. This function is 
identical to readfile() except that instead of echoing the file to standard output, it turns it 
into an array. We cover this function in more detail when we look at arrays in Chapter 3. Just 
for reference, you would call it using
 $filearray = file("$document_root/../orders/orders.txt");
 This line reads the entire file into the array called $filearray. Each line of the file is stored 
in a separate element of the array. Note that this function was not binary safe in older versions 
of PHP.
Using Other File Functions
 69
 The fourth option is to use the file_get_contents() function. This function is identical to 
readfile() except that it returns the content of the file as a string instead of outputting it to 
the browser. 

READING A CHARACTER AT A TIME #
Reading a Character: fgetc()
 while (!feof($fp)){
  $char = fgetc($fp);
  if (!feof($fp))
    echo ($char=="\n" ? "<br />": $char);
  }

A minor side effect of using fgetc() instead of fgets() is that fgetc() returns the EOF 
character, whereas fgets() does not. You need to test feof() again after you’ve read the 
character because you don’t want to echo the EOF to the browser.
 Reading a file character by character is not generally sensible or efficient unless for some reason 
you actually want to process it character by character.

READING NUMBER OF BITS ON A FILE #
fread() function 

OTHER FUNCTIONS #
checking whether a file exists using FILE_EXISTS()
how big a file is FILESIZE()  echo filesize("$document_root/../orders/orders.txt");

 $fp = fopen("$document_root/../orders/orders.txt", 'rb');
 echo nl2br(fread( $fp, filesize("$document_root/../orders/orders.txt")));
 fclose( $fp ); 
The nl2br() function converts the \n characters in the output to HTML line breaks (<br />)

DELETING A FILE //THERE IS NO FUNCTION CALLED DELETE #
UNLINK()
unlink("$document_root/../orders/orders.txt");

NAVIGATING THE POSITION OF A FILE pointer
USING REWIND(), FSEEK AND FTELL()


 The rewind() function resets the file pointer to the beginning of the file. The ftell() 
function reports how far into the file the pointer is in bytes. For example, you can add the 
following lines to the bottom of the original script (before the fclose() command):
 echo 'Final position of the file pointer is '.(ftell($fp));
 echo '<br />';
 rewind($fp);
 echo 'After rewind, the position is '.(ftell($fp));
 echo '<br />';


 A call to fseek() sets the file pointer fp at a point starting from whence and moving offset 
bytes into the file. The optional whence parameter defaults to the value SEEK_SET, which is 
effectively the start of the file. The other possible values are SEEK_CUR (the current location of 
the file pointer) and SEEK_END (the end of the file).
 The rewind() function is equivalent to calling the fseek() function with an offset of zero. 
For example, you can use fseek() to find the middle record in a file or to perform a binary 
search. If you reach the level of complexity in a data file where you need to do these kinds of 
things, your life will be much easier if you use a built-for-purpose database.


FILE LOCKS 


RELATIONAL DATABASE MANAGEMENT SYSTSEMS #
RDBMSs can provide much faster access to data than flat files. And MySQL, the database
 system we use in this book, has some of the fastest benchmarks of any RDBMS.
 RDBMSs can be easily queried to extract sets of data that fit certain criteria.
 RDBMSs have built-in mechanisms for dealing with concurrent access so that you, as a
 programmer, don’t have to worry about it.
 RDBMSs provide random access to your data.
 RDBMSs have built-in privilege systems. MySQL has particular strengths in this area.


 ARRAYS #
 Usig the array constructor
 $products = array( 'Tires', 'Oil', 'Spark Plugs' );
 
 or #
  $products = ['Tires', 'Oil', 'Spark Plugs'];

  using range fubnction

   If you want an ascending sequence of numbers stored in an array, you can use the range() 
function to automatically create the array for you. The following statement creates an array 
called numbers with elements ranging from 1 to 10:
 $numbers = range(1,10);
 The range() function has an optional third parameter that allows you to set the step size 
between values. For instance, if you want an array of the odd numbers between 1 and 10, you 
could create it as follows:
 $odds = range(1, 10, 2);
 The range() function can also be used with characters, as in this example:
 $letters = range('a', 'z');

Acccessing array elemets using square brackets #
$products[2]

Adding an element #
$products[3] = 'Fuses';


ARRAYS can have indices that are strings #

IF AAN ARRAY NEVER EXISTED #
 The following code creates the same $products array created previously with the array() 
statement:
 $products[0] = 'Tires';
 $products[1] = 'Oil';
 $products[2] = 'Spark Plugs';
 If $products does not already exist, the first line will create a new array with just one element. 
The subsequent lines add values to the array. The array is dynamically resized as you add 
elements to it. This resizing capability is not present in many other programming languages.