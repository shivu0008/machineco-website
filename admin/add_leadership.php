<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

if(isset($_POST['submit'])){

$name = $_POST['name'];
$designation = $_POST['designation'];

$photo = $_FILES['photo']['name'];

move_uploaded_file(
$_FILES['photo']['tmp_name'],
"../uploads/".$photo
);

mysqli_query($conn,"
INSERT INTO leadership (name,designation,photo)
VALUES ('$name','$designation','$photo')
");

header("Location: leadership.php");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Leadership</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
}
</style>

</head>

<body>

<div class="container mt-5">

<h2>Add Leader</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Name</label>

<input type="text"
name="name"
class="form-control"
required>

</div>


<div class="mb-3">

<label>Designation</label>

<input type="text"
name="designation"
class="form-control"
required>

</div>


<div class="mb-3">

<label>Photo</label>

<input type="file"
name="photo"
class="form-control"
required>

</div>


<button type="submit"
name="submit"
class="btn btn-success">

Add Leader

</button>

</form>

</div>

</body>
</html>