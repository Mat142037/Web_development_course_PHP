<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Numerical Operations Calculator</title>
</head>
<body>
    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];

    if (!is_numeric($num1) || !is_numeric($num2)) {
        echo "Numbers entered are not valid<br>";
    } else {

        $num1 = (float)$num1;
        $num2 = (float)$num2;

        $add_var = $num1 + $num2;
        $sub_var = $num1 - $num2;
        $mult_var = $num1 * $num2;

        $div_var = ($num2 != 0) ? $num1 / $num2 : "Cannot divide by zero";
        $mod_var = ($num2 != 0) ? $num1 % $num2 : "Undefined";

        echo "Calculations using the two numbers inputted:<br>";
        echo "Addition: $add_var<br>";
        echo "Subtraction: $sub_var<br>";
        echo "Multiplication: $mult_var<br>";
        echo "Division: $div_var<br>";
        echo "Modulus: $mod_var<br><br>";

        // Type conversions
        $is_num1_int = (int)$num1;
        $is_num2_int = (int)$num2;
        $is_num1_float = (float)$num1;
        $is_num2_float = (float)$num2;

        echo "1st Number $is_num1_int is an int: " . ($is_num1_int ? 'True' : 'False') . "<br>";
        echo "2nd Number $is_num2_int is an int: " . ($is_num2_int ? 'True' : 'False') . "<br>";
        echo "1st Number $is_num1_float is a float: " . ($is_num1_float ? 'True' : 'False') . "<br>";
        echo "2nd Number $is_num2_int is a float: " . ($is_num2_float ? 'True' : 'False') . "<br>";

        // Large numbers
        $large_num = 1e+300;
        $infinite_num = 1e+309;

        echo is_finite($large_num) 
            ? "$large_num is finite<br>" 
            : "$large_num is not finite<br>";

        echo is_infinite($infinite_num) 
            ? "$infinite_num is infinite<br>" 
            : "$infinite_num is not infinite<br>";
    }
}
?>
<br>
<form method="post">
    <label>Enter 1st Number:</label>
    <input type="text" name="num1" required>
    <label>Enter 2nd Number:</label>
    <input type="text" name="num2" required>
    <button type="submit">Submit</button>
</form>
    
</body>
</html>