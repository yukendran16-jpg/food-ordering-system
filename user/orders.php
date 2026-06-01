<?php
session_start();
include('../includes/db.php');

$user_id = $_SESSION['user_id'];

$res = mysqli_query($conn,
"SELECT orders.*, foods.food_name, foods.price
FROM orders
JOIN foods ON orders.food_id = foods.id
WHERE orders.user_id='$user_id'
ORDER BY orders.id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
    font-family:Arial;
}

.order-box{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
    box-shadow:0 5px 10px rgba(0,0,0,0.1);
}

.pending{
    color:orange;
    font-weight:bold;
}

.delivered{
    color:green;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4 text-center">📦 My Orders</h2>

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<div class="order-box">

<h5><?php echo $row['food_name']; ?></h5>

<p>Price: ₹<?php echo $row['price']; ?></p>

<p>Quantity: <?php echo $row['quantity']; ?></p>

<p>Total: ₹<?php echo $row['total_price']; ?></p>

<p>
Status:

<?php
if($row['status']=="Delivered"){
    echo "<span class='delivered'>✅ Delivered</span>";
}else{
    echo "<span class='pending'>⏳ Pending</span>";
}
?>

</p>

</div>

<?php } ?>
<a href="/food-ordering-system/user/home.php"
class="btn btn-secondary">
Back To Menu
</a>

</div>

</body>
</html>