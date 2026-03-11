<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'connect.php';

/* CREATE ORDER */
if(isset($_POST['create'])){
    $customer_id = $_POST['customer_id'];
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];
    $date = date("Y-m-d H:i:s");

    // FIXED: Changed customer_id to user_id to match your DB screenshot
    $stmt = $conn->prepare("INSERT INTO Orders (user_id, item_id, order_date, quantity) VALUES (?, ?, ?, ?)");
    
    // FIXED: "iisi" (integer, integer, string, integer)
    $stmt->bind_param("iisi", $customer_id, $item_id, $date, $quantity);
    
    if($stmt->execute()){
        header("Location: orders_crud.php"); // Refresh to show new order
        exit();
    }
    $stmt->close();
}

/* DELETE ORDER */
if(isset($_GET['delete'])){
    $order_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM Orders WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $stmt->close();
    header("Location: orders_crud.php"); // Refresh after delete
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="home.php">Home</a>
    <a href="usercrud.php">Manage Customers</a>
    <a href="items_crud.php">Menu Items</a>
    <a href="orders_crud.php">Orders</a>
</nav>

<div class="container">
    <h1>Place Order</h1>
    <form method="POST">
        <label>Customer:</label>
        <select name="customer_id" id="customerSelect" required>
            <option value="">Select Customer</option>
            <?php
            $result = $conn->query("SELECT * FROM Customers");
            while($row = $result->fetch_assoc()){
                echo "<option value='".$row['customer_id']."' 
                data-fname='".htmlspecialchars($row['first_name'])."' 
                data-lname='".htmlspecialchars($row['last_name'])."' 
                data-phone='".$row['phone_number']."'>
                ".$row['first_name']." ".$row['last_name']."
                </option>";
            }
            ?>
        </select>

        <div id="customerDetails" style="margin: 10px 0; padding: 10px; background: #eee; border-radius: 4px; display: none;"></div>

        <label>Menu Item:</label>
        <select name="item_id" required>
            <option value="">Select Item</option>
            <?php
            $result = $conn->query("SELECT * FROM Items");
            while($row = $result->fetch_assoc()){
                echo "<option value='".$row['item_id']."'>".$row['item_name']." ($".$row['price'].")</option>";
            }
            ?>
        </select>

        <label>Quantity:</label>
        <input type="number" name="quantity" min="1" value="1" required>

        <input type="submit" name="create" value="Place Order">
    </form>
</div>

<div class="form-container">
    <h2>Orders List</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php
        // FIXED: JOIN Orders.user_id ON Customers.customer_id
        $sql = "SELECT Orders.order_id, Customers.first_name, Customers.last_name, 
                Items.item_name, Orders.quantity, Orders.order_date
                FROM Orders
                JOIN Customers ON Orders.user_id = Customers.customer_id
                JOIN Items ON Orders.item_id = Items.item_id
                ORDER BY Orders.order_id DESC";

        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>".$row['order_id']."</td>";
            echo "<td>".$row['first_name']." ".$row['last_name']."</td>";
            echo "<td>".$row['item_name']."</td>";
            echo "<td>".$row['quantity']."</td>";
            echo "<td>".$row['order_date']."</td>";
            echo "<td><a href='orders_crud.php?delete=".$row['order_id']."' onclick='return confirm(\"Delete this order?\")' style='color:red;'>Delete</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

<script>
document.getElementById("customerSelect").addEventListener("change", function(){
    let selected = this.options[this.selectedIndex];
    let detailsDiv = document.getElementById("customerDetails");
    
    if(selected.value !== ""){
        detailsDiv.style.display = "block";
        detailsDiv.innerHTML = "<strong>Selected:</strong> " + selected.getAttribute("data-fname") + " " + 
                               selected.getAttribute("data-lname") + "<br><strong>Phone:</strong> " + 
                               selected.getAttribute("data-phone");
    } else {
        detailsDiv.style.display = "none";
    }
});
</script>

</body>
</html>