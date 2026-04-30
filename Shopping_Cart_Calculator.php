<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart Calculator</title>
</head>
<body>
    <?php
    $product1 = array("bread", 1.25);
    $product2 = array("milk", 0.75);
    $product3 = array("butter", 1.75);
    $product1_quantity = 10;
    $product2_quantity = 5;
    $product3_quantity = 3;

    $product1_total = $product1[1] * $product1_quantity;
    $product2_total = $product2[1] * $product2_quantity;
    $product3_total = $product3[1] * $product3_quantity;

    $grand_total = $product1_total + $product2_total + $product3_total;

    if($grand_total > 15.00){
        $discounted_total = $grand_total * 0.9;
    }

    $highest_priced_item = max($product1[1], $product2[1], $product3[1]);
    $lowest_priced_item = min($product1[1], $product2[1], $product3[1]);
    
    $order_number = rand();

    $rounded_total = round($discounted_total);

    echo "Your oder number is $order_number</br>";
    echo "Your order" . ($grand_total > 15.00 ? " was " : " was not ") . "subject to a 10% discount</br>";
    echo "The total amount of your order is " . ($grand_total > 15.00 ? $discounted_total : $grand_total) . "</br>";
    echo "Your order total rounded to the nearest integer is $rounded_total</br>";

    ?>
</body>
</html>