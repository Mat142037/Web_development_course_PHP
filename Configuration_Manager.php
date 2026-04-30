<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration Manager</title>
</head>
<body>

<?php
// Constant varibales
define ("Host", "localhost");
define ("User", "root");
define ("Password", "Password123");
define ("Database", "myapp_db");

define ("Name", "MyPHPApp");
define ("Version", "1.0.0");
define ("Debug_Mode", "Enabled");

// Constant array
define ("Languages", ["en: English", "fr: French", "es: Spanish", "ar: Arabic"]);


define ("APP_NAME", "MyPHPApp");

// Function to display config information
function display_config() {
    echo "Database Configuration:<br>";
    echo "Host: " . Host . "<br>";
    echo "User: " . User . "<br>";
    echo "Password: " . Password . "<br>";
    echo "Database: " . Database . "<br><br>";
    echo "App Information:<br>";
    echo "Name: " . Name . "<br>";
    echo "Version: " . Version . "<br>";
    echo "Debug Mode: " . Debug_Mode . "<br><br>";
    // Displaying constant array values
    echo "Supported Languages:<br>";
    echo Languages[0] . "<br>";
    echo Languages[1] . "<br>";
    echo Languages[2] . "<br>";
    echo Languages[3] . "<br><br>";
    // Demonstrating case-insensitvity check
    echo "Demonstating case-insensitivity:<br>";
    echo "APP_NAME: " . APP_NAME . "<br>";
    echo "app_name: " . (defined('app_name') ? app_name : "Not accessible") . "<br><br>";
    }

// Function to test acessing global scoped constant
function global_scope_test() {
    echo "Testing constant scope in a function (global scope):<br>";
    echo "APP_NAME inside function: " . APP_NAME . "<br><br>";
}

// Calling the functions
display_config();
global_scope_test();

// Error handling demonstartion
echo "Error handling demonstartion:<br>";
// Attempt to redifine a constant using an if block to check if it already used
if (!defined("APP_NAME")) {
    define("APP_NAME", "Newappname");
} else {
    echo "APP_NAME is already defined<br>";
}

?>    
</body>
</html>
