<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP password checker</title>
</head>
<body>
    <?php
    /* A simple PHP password checker that uses PHP functions to manipulate the
    values of the password and output the results */

    $password = "MyP@ssW0rd";
    // Function to show the legth of a string
    $password_length = strlen($password);
    // Function to count the words in a string
    $word_count = str_word_count($password);
    // Function to reverse a string
    $reverse_password = strrev($password);
    // Function to find a character or word in a string
    $char_position = strpos($password, "0");
    // Function to replace a character in a string
    $replace_password = str_replace("0", "*", $password);

    echo "The length of the password is: " . $password_length . "<br>";
    echo "The total amount of words in the password is: " . $word_count . "<br>";
    echo "The password in reverse is: " . $reverse_password . "<br>";
    echo "The position of 0 the password is: " . $char_position . "<br>";
    echo "The result of replacing 0 with * in the password is: " . $replace_password . "<br>";
    
    ?>
</body>
</html>