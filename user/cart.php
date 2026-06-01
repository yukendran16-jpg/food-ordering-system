<?php

session_start();

include('../includes/db.php');

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_GET['id'])){

    $food_id = $_GET['id'];

    $_SESSION['cart'][] = $food_id;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>My Cart</h2>

<table class="table table-bordered">

<tr>
<th>Food</th>
<th>Price</th>
</tr>

<?php

$total = 0;

if(isset($_SESSION['cart'])){

foreach($_SESSION['cart'] as $id){

$sql = "SELECT * FROM foods WHERE id='$id'";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

$total += $row['price'];

?>

<tr>

<td><?php echo $row['food_name']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

</tr>

<?php
}
}
?>

<tr>

<th>Total</th>

<th>₹<?php echo $total; ?></th>

</tr>

</table>

<a href="/food-ordering-system/user/home.php"
class="btn btn-secondary">
Back To Menu
</a>

<a href="place-order.php"
class="btn btn-success">
Place Order
</a>

</div>

</body>
</html>