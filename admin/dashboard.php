<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

?>

<?php include('../includes/header.php'); ?>

<div class="container mt-5">

    <h1>Admin Dashboard</h1>

    <a href="add-food.php" class="btn btn-success mt-3">
        Add Food
    </a>

    <a href="manage-food.php" class="btn btn-primary mt-3">
        Manage Food
    </a>

    <a href="orders.php" class="btn btn-warning mt-3">
        View Orders
    </a>

    <a href="logout.php" class="btn btn-danger mt-3">
        Logout
    </a>

</div>

<?php include('../includes/footer.php'); ?>