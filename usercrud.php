<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'connect.php';

if(isset($_POST['create'])) {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $phone = $_POST['phone_number'];

    $stmt = $conn->prepare("INSERT INTO Customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
    
    $stmt->bind_param("ssi", $fname, $lname, $phone);
    if ($stmt->execute()) {
        echo "New customer added securely!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
    <a href="home.html?page=home">Home</a>
    <a href="usercrud.php?page=items">Manage Customers</a>
    <a href="items_crud.php?page=customers">Menu Items</a>
    <a href="orders_crud.php?page=orders">Orders</a>
</nav>
    <div class="container text-center">
    <h1>Add Customer</h1>
    <p>Enter Customer details.</p>
    
    <form method="POST" action="">
        <label>First Name:</label>
        <input type="text" name="first_name" placeholder="e.g. Gabriel" required>
        
        <label>Last Name:</label>
        <input type="text" name="last_name" placeholder="e.g. Nonato" required>

        <label>Phone Number:</label>
        <input type="text" name="phone_number" placeholder="e.g. 09623937468" required>
        
        
        <input type="submit" name="create" value="Add Item to Menu">
    </form>
</div>
</body>
</html>