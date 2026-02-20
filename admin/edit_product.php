<?php
session_start();

include("../includes/db.php");

$id = $_GET['id'];

$product = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM products WHERE id=$id")
);

if(isset($_POST['update'])){

$name = $_POST['name'];
$price = $_POST['price'];

if($_FILES['image']['name'] != ""){

unlink("../uploads/".$product['image']);

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$image);

}else{

$image = $product['image'];

}

mysqli_query($conn,
"UPDATE products SET
name='$name',
price='$price',
image='$image'
WHERE id=$id");

header("Location: products.php");

}
?>

<?php include("layout.php"); ?>

<div class="container mt-4">

<h2>Edit Product</h2>

<div class="card-box">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name"
value="<?php echo $product['name']; ?>"
class="form-control">
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" name="price"
value="<?php echo $product['price']; ?>"
class="form-control">
</div>

<div class="mb-3">

<label>Current Image</label><br>

<img src="../uploads/<?php echo $product['image']; ?>"
width="120">

</div>

<div class="mb-3">

<label>New Image</label>

<input type="file"
name="image"
class="form-control">

</div>

<button name="update"
class="btn btn-primary">
Update Product
</button>

</form>

</div>

</div>

<?php include("layout-footer.php"); ?>