<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");
include("layout.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM partners WHERE id=$id");
$row = mysqli_fetch_assoc($result);


if(isset($_POST['update'])){

$name = $_POST['name'];
$category = $_POST['category'];
$description = $_POST['description'];

if($_FILES['logo']['name'] != ""){

$newLogo = time()."_".$_FILES['logo']['name'];
$tmp = $_FILES['logo']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$newLogo);

mysqli_query($conn,"
UPDATE partners SET
name='$name',
category='$category',
description='$description',
logo='$newLogo'
WHERE id=$id
");

}else{

mysqli_query($conn,"
UPDATE partners SET
name='$name',
category='$category',
description='$description'
WHERE id=$id
");

}

echo "<script>
alert('Partner updated successfully');
window.location='partners.php';
</script>";

}
?>

<div class="main">

<div class="topbar mb-4">
<h4>Edit Partner</h4>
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
<input type="text" name="name"
class="form-control"
value="<?php echo $row['name']; ?>"
required>
</div>

<div class="mb-3">
<label>Category</label>
<select name="category" class="form-control" required>
<option value="Super Stockist"
<?php if($row['category']=="Super Stockist") echo "selected"; ?>>
Super Stockist</option>

<option value="Distributor"
<?php if($row['category']=="Distributor") echo "selected"; ?>>
Distributor</option>

<option value="Service Center"
<?php if($row['category']=="Service Center") echo "selected"; ?>>
Service Center</option>
</select>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description"
class="form-control"
rows="4"><?php echo $row['description']; ?></textarea>
</div>

<div class="mb-3">
<label>Current Logo</label><br>
<img src="../uploads/<?php echo $row['logo']; ?>"
style="width:120px;height:80px;object-fit:contain;background:black;padding:5px;border-radius:8px;">
</div>

<div class="mb-3">
<label>Change Logo (optional)</label>
<input type="file" name="logo" class="form-control">
</div>

<button type="submit" name="update" class="btn btn-success">
Update Partner
</button>

</form>

</div>
</div>

</div>

<?php include("layout/footer.php"); ?>