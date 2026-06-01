<?php

include('../includes/db.php');

?>

<?php include('../includes/header.php'); ?>

<div class="container mt-5">

    <h2>Manage Food</h2>
    <a href="/food-ordering-system/admin/dashboard.php"
class="btn btn-secondary">
Back To Dashboard
</a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Food</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

<?php

$sql = "SELECT * FROM foods";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

?>

        <tr>

            <td><?php echo $row['id']; ?></td>

            <td>
                <img src="../images/<?php echo $row['image']; ?>"
                     width="100">
            </td>

            <td><?php echo $row['food_name']; ?></td>

            <td>₹<?php echo $row['price']; ?></td>

            <td>
                <a href="delete-food.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-danger">
                    Delete
                </a>
            </td>

        </tr>

<?php } ?>

    </table>

</div>

<?php include('../includes/footer.php'); ?>