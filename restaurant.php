<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Management</title>
</head>    
<body>

<div class="container">
    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    require 'connect.php';
    $page = isset($_GET['page']) ? $_GET['page'] : 'home';

    if($page === 'home') {
        include 'home.html';
    }
    elseif ($page === 'customers') {
        echo "<h2>Customer Management</h2>";
        include 'usercrud.php';
    } 
    elseif ($page === 'items') {
        echo "<h2>Menu Items</h2>";
        include 'items_crud.php'; 
    } 
    elseif ($page === 'orders') {
        echo "<h2>Order History</h2>";
        include 'orders_crud.php';
    }
    ?>
</div>

</body>
</html>