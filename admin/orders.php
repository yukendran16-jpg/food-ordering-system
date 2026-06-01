<?php

include('../includes/db.php');

?>

<?php include('../includes/header.php'); ?>

<div class="container mt-5">

<h2>All Orders</h2>

<table class="table table-bordered">

<tr>
    <th>User ID</th>
    <th>Food ID</th>
    <th>Quantity</th>
    <th>Total</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php

$sql = "SELECT * FROM orders";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

    <td><?php echo $row['user_id']; ?></td>

    <td><?php echo $row['food_id']; ?></td>

    <td><?php echo $row['quantity']; ?></td>

    <td>₹<?php echo $row['total_price']; ?></td>

    <td><?php echo $row['order_date']; ?></td>

    <td>
        <?php echo $row['status']; ?>
    </td>

    <td>

<?php
if($row['status'] != 'Delivered'){
?>

<a href="deliver.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">
Mark as Delivered
</a>

<?php
}else{
    echo "<span class='text-success'>Delivered</span>";
}
?>

    </td>

</tr>

<?php } ?>

</table>
<a href="/food-ordering-system/admin/dashboard.php"
class="btn btn-secondary">
Back To Dashboard
</a>

</div>

<?php include('../includes/footer.php'); ?>