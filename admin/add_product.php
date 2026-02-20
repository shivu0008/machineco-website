<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

include("../includes/db.php");

if(isset($_POST['add'])){

$name = $_POST['name'];
$price = $_POST['price'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$image);

mysqli_query($conn,
"INSERT INTO products(name,price,image)
VALUES('$name','$price','$image')");

header("Location: products.php");

}
?>

<?php include("layout.php"); ?>

<div class="container mt-4">

<h2>Add Product</h2>

<div class="card-box">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name"
class="form-control" required>
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" name="price"
class="form-control" required>
</div>

<div class="mb-3">
<label>Image</label>
<input type="file" name="image"
class="form-control" required>
</div>

<button name="add"
class="btn btn-success">
Add Product
</button>

</form>

</div>

</div>

<?php include("layout-footer.php"); ?>