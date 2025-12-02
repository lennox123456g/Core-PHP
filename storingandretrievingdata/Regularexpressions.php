<?php
//POSIX STTYLE OF REGEXES

//regular wxpression is a way of describing a pattern in a piece of text
//like we searched for regular expression terms shop[ and delivery]

// Matching regular expressions in PHP is more like a strstr() match than an equal  comparison 
//because you are matching a string somewhere within another string. (It can be anywhere 
//within that string unless you specify otherwise.) For example, the string "shop" matches the 
//regular expression "shop". It also matches the regular expressions "h", "ho", and so on.
// You can use special characters to indicate a meta-meaning in addition to matching characters 
//exactly. For example, with special characters you can indicate that a pattern must occur at the 
//start or end of a string, that part of a pattern can be repeated, or that characters in a pattern 
//must be of a particular type. You can also match on literal occurrences of special characters. 


//DELIMETERS 
//With PCRE regular expressions, each expression must be contained within a pair of delimiters. 
//You may choose any character that is not a letter, a number, a backslash, or whitespace. The 
//delimiter at the start and end of the string must match.
// The most commonly used delimiter is the forward slash (/). So, for example, if we wanted to 
//write a regular expression to match the word “shop,” we could write
 /shop/
//If you need to match a literal / inside the regular expression, you will need to escape it with 
//the \ (backslash) character. For example,
 /http:\/\//
 If your pattern contains many instances of your chosen delimiter, you might consider choosing 
a different delimiter. In the previous example, we might choose the # symbol instead, giving us 
the following expression:
 #http://#
//You may sometimes wish to add a pattern modifier after the closing delimiter. For example,
 /shop/i
// would match the word “shop” in a case-insensitive fashion. This is by far the most commonly 
//used modifier. You may find others in the PHP manual.

//CHARCTER CLASESS AND TYPES 
// Using character sets immediately gives regular expressions more power than exact matching 
//expressions. Character sets can be used to match any character of a particular type; they’re 
//really a kind of wildcard.
//Introducing Regular Expressions
// First, you can use the . character as a wildcard for any other single character except a newline 
//(\n). For example, the regular expression
 /.at/

//matches the strings "cat", "sat", and "mat", among others. This kind of wildcard matching is 
//often used for filename matching in operating systems.
// With regular expressions, however, you can be more specific about the type of character you 
//would like to match and can actually specify a set that a character must belong to. In the 
//preceding example, the regular expression matches "cat" and "mat" but also matches "#at". 
//If you want to limit this to a character between a and z, you can specify it as follows:

/[a-z]at/

//Anything enclosed in the square brackets ([ and ]) is a character class—a set of characters 
//to which a matched character must belong. Note that the expression in the square brackets 
//matches only a single character.
//You can list a set; for example,
 /[aeiou]/

// means any vowel.
// You can also describe a range, as you just did using the special hyphen character, or a set of 
//ranges, as follows:
 /[a-zA-Z]/
// This set of ranges stands for any alphabetic character in upper- or lowercase.
// You can also use sets to specify that a character cannot be a member of a set. For example,
 /[^a-z]/
 
//matches any character that is not between a and z. The caret symbol (^, sometimes called 
//circumflex) means not when it is placed inside the square brackets. It has another meaning 
//when used outside square brackets, which we look at shortly


 Class
 Matches
 [[:alnum:]]
 Alphanumeric characters
 [[:alpha:]]
 Alphabetic characters
 [[:ascii:]]
 ASCII characters
 [[:lower:]]
 Lowercase letters
 [[:upper:]]
 Uppercase letters
 [[:word:]]
 “Word” characters (letters, digits, or the underscore)
 [[:digit:]]
 Decimal digits
 [[:xdigit:]]
 Hexadecimal digits
 [[:punct:]]
 Punctuation
 [[:blank:]]
 Tabs and spaces
 [[:space:]]
 Whitespace characters
 [[:cntrl:]]
 Control characters
 [[:print:]]
 All printable characters
 [[:graph:]]  All printable characters except for space


//Note that the enclosing square brackets delimit the class, and the inner square brackets are part 
//of the class name. For example,
/[[:alpha]1-5]/


//Repetition
//Often, you may want to specify that there might be multiple occurrences of a particular string 
//or class of character. 
//You can represent this using three special characters in your regular expression. The ∗ symbol 
//means that the pattern can be repeated zero or more times, and the + symbol means that the 
//pattern can be repeated one or more times. The ? symbol means that the pattern should appear 
//either once or not at all. The symbol should appear directly after the part of the expression that 
//it applies to. For example,
 /[[:alnum:]]+/
// means “at least one alphanumeric character.”



// Subexpressions
// Being able to split an expression into subexpressions is often useful so that you can, for 
//example, represent “at least one of these strings followed by exactly one of those.” You can split 
//expressions using parentheses, exactly the same way as you would in an arithmetic  expression. 
//For example,
/(very )*large/
// matches "large", "very large", "very very large", and so on.


//Counted Subexpressions
// You can specify how many times something can be repeated by using a numerical  expression 
//in curly braces ({}). You can show an exact number of repetitions ({3} means exactly 
//three  repetitions), a range of repetitions ({2,4} means from two to four repetitions), or an 
//open-ended range of repetitions ({2,} means at least two repetitions).
// For example,
 /(very ){1,3}/
// matches "very ", "very very ", and "very very very ".//



//Anchoring to the Beginning or End of a String
// As we've discussed, the pattern /[a-z]/ will match any string containing a lowercase  alphabetic 
//character. It does not matter whether the string is one character long or contains a single 
//matching character in a longer string.
// You also can specify whether a particular subexpression should appear at the start, the end, 
//or both. This capability is useful when you want to make sure that only your search term and 
//nothing else appears in the string.
// The caret symbol (^) is used at the start of a regular expression to show that it must appear at 
//the beginning of a searched string, and $ is used at the end of a regular expression to show that 
//it must appear at the end.
// For example, the following matches bob at the start of a string:
 /^bob/
// This pattern matches com at the end of a string:
 /com$/
// Finally, this pattern matches a string containing only a single character between a and z:
 /^[a-z]$/

// Branching
// You can represent a choice in a regular expression with a vertical pipe. For example, if you want 
//to match com, edu, or net, you can use the following expression:
 /com|edu|net/


// Matching Literal Special Characters
// If you want to match one of the special characters mentioned in the preceding sections, such 
//as ., {, or $, you must put a backslash (\) in front of it. If you want to represent a backslash, 
//you must replace it with two backslashes (\\).//
// Be careful to put your regular expression patterns in single-quoted strings in PHP. Using regular 
//expressions in double-quoted PHP strings adds unnecessary complications. PHP also uses the 
//backslash to escape special characters—such as a backslash. If you want to match a backslash in 
//your pattern, you need to use two to indicate that it is a literal backslash, not an escape code.
// Similarly, if you want a literal backslash in a double-quoted PHP string, you need to use two 
//for the same reason. The somewhat confusing, cumulative result of these rules is that a double
//quoted PHP string that represents a regular expression containing a literal backslash needs 
//four backslashes. The PHP interpreter will parse the four backslashes as two, then the regular 
//expression interpreter will parse the two as one.
// The dollar sign is also a special character in double-quoted PHP strings and regular expressions. 
//To get a literal $ matched in a pattern, you would need "\\\$". Because this string is in double 
//quotation marks, PHP will pa



//THE DEIFEFRENT CHARTERS USED OUTSEIDE BRACKETS AND THERE MEANING
//MATE CHATRACTERS TEHY ARE CALLED 
 \  Escape character
 ^  Match at start of string
 $  Match at end of string
 .  Match any character except newline (\n)
 |  Start of alternative branch (read as OR)
 (  Start subpattern
 )  End subpattern
 *  Repeat zero or more times
 +  Repeat one or more times
 {  Start min/max quantifier
 }  End min/max quantifier
 ?  Mark a subpattern as optional
 \  Escape character
 ^  NOT, only if used in initial position
 - Used to specify character ranges




 //ESCAPES SEQUENCES 
// Escape sequences are parts of a pattern that begin with the backslash character (\). These fall 
//into several categories.
// First, backslash may be used to escape one of the meta characters, as discussed in the previous 
//two sections.
// Second, backslash is used as the start of a set of character sequences used to represent non
//printing characters. We’ve already seen several of these in other contexts, such as \n (newline), 
//\r (carriage return), and \t (tab). A couple of other useful ones are \cx to represent Control-x 
//(where x is any character) and \e to represent escape.
// Third, backslash is used as the start of a set of generic character types. The possible types are 
//listed  BELOW

 CharacterType  Meaning
 \d       A decimal digit
 \D       Anything but a decimal digit
 \h        Horizontal whitespace
 \H  Anything but horizontal whitespace
 \s  Whitespace
 \S  Anything but whitespace
 \v  Vertical whitespace
 \V  Anything but whitespace
 \w  “Word” characters 
\W  Anything but "word" characters


// A “word” character is generally speaking any letter, digit, or underscore. However, if you are 
//using locale-specific matching, this will include letters in the appropriate locales; for example, 
//accented letters.
// There are two other uses of the backslash. One is to begin a back reference, and the other is to 
//begin an assertion. We will cover these uses in the next two sections


//Backreferences
// Backreferences are traditionally where non-Perl programmers throw up their hands. However, 
//they are not actually that complex.
// A backreference in a pattern is indicated by a backslash followed by a digit (and possibly more 
//than one, depending on the context). It is used for matching the same subexpression appearing 
//in more than one place in a string, without explicitly specifying the value.
// For example, take the following pattern:
 /^([a-z]+) \1 black sheep/

// The \1 here is a backreference to the previously matched subexpression—that is, ([a-z]+), 
//which is one or more alphabetical characters.
// Given this pattern, the string
// baa baa black sheep
// will match, but the string
// blah baa black sheep
// will not. This is because the backreference effectively says “find the term that matched the 
//previous subexpression, and match the exact same thing again”.
// If multiple subexpressions have previously been encountered, they are effectively numbered in 
//order starting at 1, if you wish to use them in backreferences.

//ASEERTIONS  MORE RESEARCH NEEDED
 \b     Word boundary
 \B     Not a word boundary
 \A     Start of subject
 \z     End of subject
 \Z     End of subject or newline at end
 \G     First matching position in subject

 
// Putting It All Together for the Smart Form
// There are at least two possible uses of regular expressions in the Smart Form application. The 
//first use is to detect particular terms in the customer feedback. You can be slightly smarter 
//about this by using regular expressions. Using a string function, you would have to perform 
//three different searches if you wanted to match on "shop", "customer service", or 
//"retail". With a regular expression, you can match all three:
 /shop|customer service|retail/

// The second use is to validate customer email addresses in the application by encoding the 
//standardized format of an email address in a regular expression. The format includes some 
//alphanumeric or punctuation characters, followed by an @ symbol, followed by a string of 
//alphanumeric and hyphen characters, followed by a dot, followed by more alphanumeric and 
//hyphen characters and possibly more dots, up until the end of the string, which encodes as 
//follows:
 /^[a-zA-Z0-9_\-.]+@[a-zA-Z0-9\-]+\.[a-zA-Z0-9\-.]+$/

// The subexpression ^[a-zA-Z0-9_\-.]+ means “start the string with at least one letter, 
//number, underscore, hyphen, or dot, or some combination of those.” Note that when a dot 
//is used at the beginning or end of a character class, it loses its special wildcard meaning and 
//becomes just a literal dot.
// The @ symbol matches a literal @.

//The subexpression [a-zA-Z0-9\-]+ matches the first part of the hostname including 
//alphanumeric characters and hyphens. Note that you slash out the hyphen because it’s a 
//special character inside square brackets.
// The \. combination matches a literal dot (.). We are using a dot outside character classes, so 
//we need to escape it to match only a literal dot.
//128 Chapter 4  String Manipulation and Regular Expressions
 
//The subexpression [a-zA-Z0-9\-\.]+$ matches the rest of a domain name, including letters, 
//numbers, hyphens, and more dots if required, up until the end of the string.
// A bit of analysis shows that you can easily produce invalid email addresses that will still match 
//this regular expression. It is almost impossible to catch them all, but this will improve the 
//situation a little. You can refine this expression in many ways. You can, for example, list valid 
//top-level domains (TLDs). Be careful when making things more restrictive, though, because 
//a validation function that rejects 1% of valid data is far more annoying than one that allows 
//through 10% of invalid data.
// Now that you have read about regular expressions, you’re ready to look at the PHP functions 
//that use them.



//regular expressions used with preg_match function()

//The preg_match() function returns 1 if a match was found, 0 if a match was not found, and 
//FALSE if an error occurred. This means you need to use identity (===) to test what is returned, 
//to avoid confusion between 0 and FALSE.

// You can adapt the Smart Form example to use regular expressions by adding the following code 
//to the order processing script:
 if (preg_match('/^[a-zA-Z0-9_\-\.]+@[a-zA-Z0-9\-]+\.[a-zA-Z0-9\-\.]+$/',
 $email) === 0) {
    echo "<p>That is not a valid email address.</p>".
         "<p>Please return to the previous page and try again.</p>";
    exit;
 }
 $toaddress = 'feedback@example.com';  // the default value
 if (preg_match('/shop|customer service|retail/', $feedback)) {
    $toaddress = 'retail@example.com';
 } else if (preg_match('/deliver|fulfill/', $feedback)) {
    $toaddress = 'fulfillment@example.com';
 } else if (preg_match('/bill|account/', $feedback)) {
    $toaddress = 'accounts@example.com';
 }
 if (preg_match('/bigcustomer\.com/', $email)) {
    $toaddress = 'bob@example.com';
}

//preg_replace()
// You can also use regular expressions to find and replace substrings in the same way as you used 
//str_replace(), using the function preg_replace(). This function has the following prototype:
// mixed preg_replace(string pattern, string replacement, string subject[, int limit=-1[, 
//int &count]])
// This function searches for the regular expression pattern in the subject string and replaces it 
//with the string replacement.
// The limit parameter specifies the maximum number of replacements to make. The default is -1, 
//meaning no limit.
// The count parameter, if supplied, will be filled with the total number of replacements made

// Splitting Strings with Regular Expressions
// Another useful regular expression function is preg_split(), 

//The flags parameter accepts the following constants, which can be combined 
//via bitwise OR (|):
 
// PREG_SPLIT_NO_EMPTY, means that only non-empty pieces will be returned.
// PREG_SPLIT_DELIM_CAPTURE means that the delimiters will be returned as pieces.
// PREG_SPLIT_OFFSET_CAPTURE means that the location of each piece in the original
// string will be returned in the same way that the preg_match() function does it.


// This function can be useful for splitting up email addresses, domain names, or dates. For 
//example,
 $address = 'username@example.com';
 $arr = preg_split ('/\.|@/', $address);
 while (list($key, $value) = each ($arr)) {
  echo '<br />'.$value;
 }
//This example splits the =email address into its three components and prints each on a 
//separate line:
 username
 example
 com


 