<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'connect.php';

if(isset($_POST['create'])) {
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO Items (item_name, price, category, quantity) VALUES (?, ?, ?, ?)");
    
    $stmt->bind_param("sdsi", $item_name, $price, $category, $quantity);
    if ($stmt->execute()) {
        echo "New item added securely!"; 
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 <nav>
    <a href="home.php">Home</a>
    <a href="usercrud.php">Manage Customers</a>
    <a href="items_crud.php">Menu Items</a>
    <a href="orders_crud.php">Orders</a>
</nav>

<div class="container" style="justify-content: center;">
    <h1>Add New Menu Item</h1>
    <p>Enter the details for the new brewery offering.</p>
    <div class="form-container">
    <form method="POST" action="">
        <label>Item Name:</label>
        <input type="text" name="item_name" placeholder="e.g. IPA Beer" required>
        
        <label>Price ($):</label>
        <input type="number" step="0.01" name="price" placeholder="0.00" required>

        <label>Quantity:</label>
        <input type="number" name="quantity" placeholder="5" required>
        
        <label>Category:</label>
        <select name="category" required>
            <option value="Drinks">Drinks</option>
            <option value="Food">Food</option>
            <option value="Merchandise">Dessert</option>
        </select>
        
        <input type="submit" name="create" value="Add Item to Menu">
    </form>
</div>
</div>

</body>
</html>