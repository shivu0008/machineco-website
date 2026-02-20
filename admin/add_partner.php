<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");
include("layout.php");


if(isset($_POST['submit'])){

$name = $_POST['name'];
$category = $_POST['category'];
$description = $_POST['description'];

$logo = time()."_".$_FILES['logo']['name'];
$tmp = $_FILES['logo']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$logo);

mysqli_query($conn,"
INSERT INTO partners (name,logo,description,category)
VALUES ('$name','$logo','$description','$category')
");

echo "<script>
alert('Partner added successfully');
window.location='partners.php';
</script>";

}
?>

<div class="main">

<div class="topbar mb-4">
<h4>Add Partner</h4>
</div>

<div class="card shadow-lg border-0 bg-dark text-light"
style="
background: rgba(255,255,255,0.05);
backdrop-filter: blur(10px);
border-radius: 15px;
">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Partner Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Category</label>
<select name="category" class="form-control" required>
<option value="">Select Category</option>
<option value="Super Stockist">Super Stockist</option>
<option value="Distributor">Distributor</option>
<option value="Service Center">Service Center</option>
</select>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control" rows="4"></textarea>
</div>

<div class="mb-3">
<label>Logo</label>
<input type="file" name="logo" class="form-control" required>
</div>

<button type="submit" name="submit" class="btn btn-primary">
Add Partner
</button>

</form>

</div>
</div>

</div>

<?php include("layout/footer.php"); ?>