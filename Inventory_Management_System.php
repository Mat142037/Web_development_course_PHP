<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=], initial-scale=1.0">
    <title>Inventory Management System</title>
</head>
<body>
    <?php
    // Assocoative array to store inventory data
    $store_items = array("Television" => array("name" => "Television", "price" => 500.00, "quantity" => 15), 
    "Laptop" => array("name" => "Laptop", "price" => 1000.00, "quantity" => 25),
    "Headphones" => array("name" => "Headphones", "price" => 75.00, "quantity" => 20),
    "Mobile Phone" => array("name" => "Mobile Phone", "price" => 250.00, "quantity" => 30),
    "Laptop bag" => array("name" => "Laptop bag", "price" => 35.00, "quantity" => 15)
    );

    echo "Store Inventory List: <br><br>";

    // Function to display current inventory and total value of the entire inventory
    function display_current_inventory($items) {
        $inventory_total_value = 0;
        $item_total_value = 0;
        // Foreach loop to go through the array of items
        foreach($items as $itemName => $inventory) {
            echo "Item: " . $itemName . "<br>";
            echo "Price: £" . $inventory['price'] . "<br>";
            echo "Quantity: " . $inventory['quantity'] . "<br>";
            $item_total_value = $inventory['price'] * $inventory['quantity'];
            echo "Total Value: £" . $item_total_value . "<br><br>";
            $inventory_total_value += $inventory['price'];
        }
        echo "The total value of items in the inventory is: £" . number_format($inventory_total_value, 2) . "<br><br>";
    };

    // Function to update the inventory
    function update_inventory($array, $items, $quantity) {
        // foreach($items as $itemName => $inventory) {
        if(array_key_exists($items, $array)) {
            $array[$items]['quantity'] += $quantity;  
            echo "Updated " . $array[$items]['name'] . ". New quantity: " . $array[$items]['quantity'] . "<br>";      
        }
    }

    // Function to check for low stock
    function low_stock($items) {
        $low_stock_marker = 25;
        echo "Low stock checker (less than 25):<br>";
        echo "Checking low stock items...<br>";
        foreach($items as $itemName => $inventory) {
            if($inventory['quantity'] < $low_stock_marker) {
                echo $itemName . ": " . $inventory['quantity'] . "<br>";
            }
        }
        echo "<br><br>";
    }

    // Function to discount price
    function discount($items, $discount) {
        echo $discount . "% Discount applied to all items......<br>";
        foreach($items as $itemName => $inventory) {
            $inventory['price'] *= (1 - $discount / 100);
            echo "The discounted price of " . $itemName . " is £" . number_format($inventory['price'], 2) . "<br>";
        }
    }

    display_current_inventory($store_items);
    echo "Updating inventory......<br>";
    update_inventory($store_items, 'Laptop', 30);
    update_inventory($store_items, 'Laptop bag', 35);
    echo "<br>";
    low_stock($store_items);
    discount($store_items, 10)

    ?>
</body>
</html>