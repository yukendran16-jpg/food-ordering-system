<?php

session_start();

include('../includes/db.php');

$user_id = $_SESSION['user_id'];

$total = 0;

if(isset($_SESSION['cart'])){

foreach($_SESSION['cart'] as $food_id){

$food = mysqli_query($conn,
"SELECT * FROM foods WHERE id='$food_id'");

$row = mysqli_fetch_assoc($food);

$price = $row['price'];

$total += $price;

$sql = "INSERT INTO orders
(user_id,food_id,quantity,total_price)
VALUES
('$user_id','$food_id','1','$price')";

mysqli_query($conn,$sql);

}

unset($_SESSION['cart']);

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Order Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5 text-center">

<h1>Order Placed Successfully</h1>

<h3>Total Paid : ₹<?php echo $total; ?></h3>

<a href="/food-ordering-system/user/home.php"
class="btn btn-primary mt-3">
Back To Home
</a>

</div>

</body>
</html>