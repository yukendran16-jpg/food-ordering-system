<?php

include('../includes/db.php');

if(isset($_POST['add'])){

    $food_name = $_POST['food_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "../images/".$image
    );

    $sql = "INSERT INTO foods
            (food_name,price,image,description)
            VALUES
            ('$food_name','$price','$image','$description')";

    mysqli_query($conn,$sql);

    echo "<script>alert('Food Added');</script>";
}

?>

<?php include('../includes/header.php'); ?>

<div class="container mt-5">

    <div class="card p-4">

        <h2>Add Food</h2>
        <a href="/food-ordering-system/admin/dashboard.php"
class="btn btn-secondary">
Back To Dashboard
</a>

        <form method="POST" enctype="multipart/form-data">

            <input type="text"
                   name="food_name"
                   class="form-control mb-3"
                   placeholder="Food Name"
                   required>

            <input type="number"
                   name="price"
                   class="form-control mb-3"
                   placeholder="Price"
                   required>

            <textarea name="description"
                      class="form-control mb-3"
                      placeholder="Description"></textarea>

            <input type="file"
                   name="image"
                   class="form-control mb-3"
                   required>

            <button type="submit"
                    name="add"
                    class="btn btn-success">
                Add Food
            </button>

        </form>

    </div>

</div>

<?php include('../includes/footer.php'); ?>