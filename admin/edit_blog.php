<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

include("../includes/db.php");
include("layout.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM blogs WHERE id=$id");
$blog = mysqli_fetch_assoc($result);


if(isset($_POST['update'])){

$title = $_POST['title'];
$content = $_POST['content'];

if($_FILES['image']['name']!=""){

$image = time()."_".$_FILES['image']['name'];

move_uploaded_file(
$_FILES['image']['tmp_name'],
"../uploads/".$image
);

mysqli_query($conn,"
UPDATE blogs SET
title='$title',
content='$content',
image='$image'
WHERE id=$id
");

}else{

mysqli_query($conn,"
UPDATE blogs SET
title='$title',
content='$content'
WHERE id=$id
");

}

echo "<script>
alert('Blog Updated Successfully');
window.location='blogs.php';
</script>";

}

?>


<div class="container mt-4">

<h3>Edit Blog</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Title</label>

<input type="text"
name="title"
class="form-control"
value="<?php echo htmlspecialchars($blog['title']); ?>"
required>

</div>


<div class="mb-3">

<label>Content</label>

<textarea name="content"
class="form-control"
rows="6"
required><?php echo htmlspecialchars($blog['content']); ?></textarea>

</div>


<div class="mb-3">

<label>Current Image</label><br>

<img src="../uploads/<?php echo $blog['image']; ?>"
style="width:150px;border-radius:8px;">

</div>


<div class="mb-3">

<label>Change Image (optional)</label>

<input type="file"
name="image"
class="form-control">

</div>


<button type="submit"
name="update"
class="btn btn-info">

Update Blog

</button>

</form>

</div>