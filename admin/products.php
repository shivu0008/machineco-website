<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

/* DELETE PRODUCT */

if(isset($_GET['delete'])){

$id = $_GET['delete'];

$get = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT image FROM products WHERE id=$id")
);

unlink("../uploads/".$get['image']);

mysqli_query($conn,"DELETE FROM products WHERE id=$id");

header("Location: products.php");
}

?>

<?php include("layout.php"); ?>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Products Management</h2>

<a href="add_product.php" class="btn btn-primary">
+ Add Product
</a>

</div>


<div class="card-box">

<table class="table table-dark table-hover">

<thead>

<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Actions</th>
</tr>

</thead>

<tbody>

<?php

$result = mysqli_query($conn,
"SELECT * FROM products ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="../uploads/<?php echo $row['image']; ?>"
width="60" height="60"
style="object-fit:cover;border-radius:8px;">
</td>

<td><?php echo $row['name']; ?></td>

<td>₹ <?php echo $row['price']; ?></td>

<td>

<a href="edit_product.php?id=<?php echo $row['id']; ?>"
class="btn btn-info btn-sm">Edit</a>

<a href="products.php?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this product?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

