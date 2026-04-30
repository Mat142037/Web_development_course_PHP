<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile System</title>
</head>
<body>
    <?php

// User profile
$user_name = "John Smith";
$user_age = 35;
$login_count = 14;

// General greeting
echo "";
// Time based greeting
echo "Time based greeting: <br><br>";

    //Function to get current hour
    function get_current_hour() {
        return date('h');
    }

    // Function to display a message depending on time of the day using a if..esleif condition
    function greeting($hour, $name) {
        if ($hour >= 5 && $hour < 12) {
            echo "Good morning! " . $name;
        } elseif ($hour >= 12 && $hour < 18) {
            echo "Good afternoon! " . $name;
        } else {
            echo "Good evening! " . $name;
        }
    }
    // Calling the function
    $current_hour = get_current_hour();
greeting($current_hour, $user_name);

echo "<br>";
echo "The current time is " . date('h') . ":" . date('i') . "<br>";

// Age Verification System
echo "<br><br>";
echo "Age verification system:<br>";
echo "You are " . $user_age . " years old<br>";
echo "Your permission status is: <br>";


    function age_verification($age) {
        if ($age < 13) {
            echo "Permission not allowed, you are a minor";
        } elseif ($age >= 13 && $age < 18) {
            echo "Permission not allowed, you are a teenager";
        } elseif ($age >= 18 && $age < 65) {
            echo "Permission allowed, you are a adult";
        } else {
            echo "Permission not allowed, you have retired";
        }
    }
age_verification($user_age);

// User type classification

echo "<br><br>";
echo "User type classication system:<br>";
echo "The login count will determine your user category<br>";
echo "Your current login count is: " . $login_count . "<br>";


    // Function with a switch condition to classify user
    function login_count($count) {
        switch ($count) {
            case ($count < 2):
                echo "You are classed as a new user";
                break;
            case ($count >= 2 && $count < 11):
                echo "You are classed as a beginner user";
                break;
            case ($count >= 11 && $count <26):
                echo "You are classed as a regular user";
                break;
            case ($count >=26):
                echo "You are classed as an expert user";
        }
    }

login_count($login_count);








    ?>
</body>
</html>