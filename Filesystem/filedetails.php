 <!DOCTYPE html>
 <html>
 <head>
  <title>File Details</title>
 </head>
 <body>
 <?php
  if (!isset($_GET['file'])) 
  {
     echo "You have not specified a file name.";
  } 
  else {
     $uploads_dir = '/path/to/uploads/';
     // strip off directory information for security
     $the_file = basename($_GET['file']);  
     $safe_file = $uploads_dir.$the_file;
     echo '<h1>Details of File: '.$the_file.'</h1>';
     echo '<h2>File Data</h2>';
     echo 'File Last Accessed: '.date('j F Y H:i', fileatime($safe_file)).'<br/>';
     echo 'File Last Modified: '.date('j F Y H:i', filemtime($safe_file)).'<br/>';
     $user = posix_getpwuid(fileowner($safe_file));
     echo 'File Owner: '.$user['name'].'<br/>';
     $group = posix_getgrgid(filegroup($safe_file));
     echo 'File Group: '.$group['name'].'<br/>';
     echo 'File Permissions: '.decoct(fileperms($safe_file)).'<br/>';
     echo 'File Type: '.filetype($safe_file).'<br/>';
     echo 'File Size: '.filesize($safe_file).' bytes<br>';
     echo '<h2>File Tests</h2>';
     echo 'is_dir: '.(is_dir($safe_file)? 'true' : 'false').'<br/>';
     echo 'is_executable: '.(is_executable($safe_file)? 'true' : 'false').'<br/>';
     echo 'is_file: '.(is_file($safe_file)? 'true' : 'false').'<br/>';
     echo 'is_link: '.(is_link($safe_file)? 'true' : 'false').'<br/>';
     echo 'is_readable: '.(is_readable($safe_file)? 'true' : 'false').'<br/>';
     echo 'is_writable: '.(is_writable($safe_file)? 'true' : 'false').'<br/>';
  }
 ?>
 </body>
 </html>



 
 Let’s examine what each of the functions used in Listing 17.6 does. As mentioned previously, 
the basename() function gets the name of the file without the directory. (You can also use the 
dirname() function to get the directory name without the filename.)
 The fileatime() and filemtime() functions return the timestamp of the time the file was 
last accessed and last modified, respectively. We reformatted the timestamp here using the 
date() function make it more human readable. These functions return the same value on 
some operating systems (as in the example) depending on what information the system stores.
 The fileowner() and filegroup() functions return the user ID (uid) and group ID (gid) 
of the file. These IDs can be converted to names using the functions posix_getpwuid() and 
posix_getgrgid(), respectively, which makes them a bit easier to read. These functions take 
the uid or gid as a parameter and return an associative array of information about the user or 
group, including the name of the user or group, as we have used in this script.
 The fileperms() function returns the permissions on the file. We reformatted them as an 
octal number using the decoct() function to put them into a format more familiar to Unix 
users.
 The filetype() function returns some information about the type of file being examined. 
The possible results are fifo, char, dir, block, link, file, and unknown.
 The filesize() function returns the size of the file in bytes.
 The second set of functions—is_dir(), is_executable(), is_file(), is_link(), 
is_readable(), and is_writable()—all test the named attribute of a file and return true 
or false.
 Alternatively, you could use the function stat() to gather a lot of the same information. 
When passed a file, this function returns an array containing similar data to these functions. 
The lstat() function is similar, but for use with symbolic links.
 All the file status functions are quite expensive to run in terms of time. Their results are 
therefore cached. If you want to check some file information before and after a change, you 
need to call
 clearstatcache();
 to clear the previous results. If you want to use the previous script before and after changing 
some of the file data, you should begin by calling this function to make sure the data produced 
is up to date