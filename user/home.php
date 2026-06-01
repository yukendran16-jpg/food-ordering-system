<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$categories = [
    "Biryani",
    "Main Course",
    "Starters",
    "Desserts",
    "Drinks"
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Hotel Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
    font-family:Arial;
}

.topbar{
    background:#111;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.section-title{
    margin-top:40px;
    margin-bottom:20px;
    font-weight:bold;
    border-left:5px solid orange;
    padding-left:10px;
}

.food-card{
    border:none;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
    transition:0.3s;
}

.food-card:hover{
    transform:scale(1.03);
}

.food-img{
    width:100%;
    height:200px;
    object-fit:cover;
}

.price{
    color:green;
    font-weight:bold;
    font-size:18px;
}

</style>

</head>

<body>

<div class="topbar">

<div style="flex:1; text-align:center;">
    <h4 style="margin:0;">🍽️ Luxury Hotel Menu</h4>
</div>

<div>
<a href="cart.php" class="btn btn-warning btn-sm">Cart</a>
<a href="orders.php" class="btn btn-success btn-sm">My Orders</a>
<a href="logout.php" class="btn btn-success btn-sm">Logout</a>
</div>

</div>

</div>

<div class="container">

<?php
foreach($categories as $cat){

echo "<h3 class='section-title'>$cat</h3>";
echo "<div class='row'>";

$res = mysqli_query($conn,
"SELECT * FROM foods WHERE category='$cat'");

while($row=mysqli_fetch_assoc($res)){
?>

<div class="col-md-3 mb-4">

<div class="card food-card">

<img src="<?php echo $row['image']; ?>"
class="food-img">

<div class="card-body text-center">

<h5><?php echo $row['food_name']; ?></h5>

<p><?php echo $row['description']; ?></p>

<p class="price">₹<?php echo $row['price']; ?></p>

<a href="cart.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary w-100">
Add To Cart
</a>

</div>

</div>

</div>

<?php
}

echo "</div>";
}
?>

</div>
<!-- FOOTER START -->
<footer style="background: linear-gradient(135deg,#111,#2c3e50); color:white; padding:30px 0; margin-top:50px;">

<div class="container">

<div class="row">

<!-- ABOUT -->
<div class="col-md-4">
<h5 style="color:#f1c40f;">🍽️ Luxury Hotel</h5>
<p>
Fresh & delicious food delivered fast.<br>
Best quality ingredients with rich taste.
</p>
</div>

<!-- CONTACT -->
<div class="col-md-4">
<h5 style="color:#f1c40f;">📞 Contact</h5>
<p>Phone: +91 98765 43210</p>
<p>Email: hotelfood@gmail.com</p>
<p>Open: 9 AM - 11 PM</p>
</div>

<!-- ADDRESS -->
<div class="col-md-4">
<h5 style="color:#f1c40f;">📍 Address</h5>
<p>
Luxury Hotel,<br>
Main Road, Chennai,<br>
Tamil Nadu, India
</p>
</div>

</div>

<hr style="border-color:rgba(255,255,255,0.2)">

<p class="text-center" style="margin:0;">
© 2026 Luxury Hotel Food Ordering System | All Rights Reserved
</p>

</div>

</footer>
<!-- FOOTER END -->

</body>
</html>