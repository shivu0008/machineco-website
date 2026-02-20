<?php
include("layout.php");
include("../includes/db.php");
?>

<h2>Manage Slider</h2>

<form method="POST" enctype="multipart/form-data"
style="background:#1e293b;padding:20px;border-radius:10px;width:400px;">

<input type="text"
name="title"
placeholder="Title"
required
style="width:100%;padding:10px;margin:10px 0;">

<input type="text"
name="subtitle"
placeholder="Subtitle"
required
style="width:100%;padding:10px;margin:10px 0;">

<input type="file"
name="media"
required>

<button name="upload"
style="padding:10px;background:#00c6ff;border:none;color:white;margin-top:10px;">
Upload Slide
</button>

</form>

<br>

<?php

if(isset($_POST['upload'])){

$title = $_POST['title'];
$subtitle = $_POST['subtitle'];

$file = $_FILES['media']['name'];
$tmp = $_FILES['media']['tmp_name'];

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

$type = ($ext == "mp4") ? "video" : "image";

$newName = time().".".$ext;

move_uploaded_file($tmp,"../uploads/".$newName);

mysqli_query($conn,
"INSERT INTO slider(title,subtitle,media,type)
VALUES('$title','$subtitle','$newName','$type')");

echo "Slide uploaded";

}

?>

<hr>

<h3>All Slides</h3>

<?php

$result = mysqli_query($conn,"SELECT * FROM slider");

while($row = mysqli_fetch_assoc($result)){

echo "

<div style='background:#1e293b;padding:15px;margin:10px;'>

<h3>".$row['title']."</h3>

<p>".$row['subtitle']."</p>

<a href='edit_slide.php?id=".$row['id']."'
style='color:#00c6ff;margin-right:15px;'>Edit</a>

<a href='delete_slide.php?id=".$row['id']."'
style='color:red;'>Delete</a>

</div>

";

}

?>

