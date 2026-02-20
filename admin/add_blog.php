<?php
session_start();
if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

include("../includes/db.php");
include("layout.php");

if(isset($_POST['submit'])){

$title = $_POST['title'];
$content = $_POST['content'];

$image = time()."_".$_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$image);

mysqli_query($conn,"
INSERT INTO blogs(title,image,content)
VALUES('$title','$image','$content')
");

echo "<script>
alert('Blog added successfully');
window.location='blogs.php';
</script>";

}
?>

<div class="main">

<div class="topbar mb-4">
<h4>Add Blog</h4>
</div>

<div class="card bg-dark text-light p-4">

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title"
class="form-control mb-3"
placeholder="Blog Title" required>

<input type="file" name="image"
class="form-control mb-3" required>

<textarea name="content"
class="form-control mb-3"
rows="6"
placeholder="Blog Content" required></textarea>

<button type="submit"
name="submit"
class="btn btn-primary">
Publish Blog
</button>

</form>

</div>

</div>

<?php include("layout/footer.php"); ?>