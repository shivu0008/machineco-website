<?php
include("layout.php");
include("../includes/db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT * FROM slider WHERE id='$id'");

$slide = mysqli_fetch_assoc($result);
?>

<h2>Edit Slide</h2>

<form method="POST"
enctype="multipart/form-data"
style="background:#1e293b;padding:20px;border-radius:10px;width:400px;">

<input type="text"
name="title"
value="<?php echo $slide['title']; ?>"
required
style="width:100%;padding:10px;margin:10px 0;">

<input type="text"
name="subtitle"
value="<?php echo $slide['subtitle']; ?>"
required
style="width:100%;padding:10px;margin:10px 0;">

<p>Current Media:</p>

<?php
if($slide['type']=="video"){
echo "<video width='100%' controls>
<source src='../uploads/".$slide['media']."'>
</video>";
}else{
echo "<img src='../uploads/".$slide['media']."' width='100%'>";
}
?>

<br><br>

<input type="file"
name="media">

<br><br>

<button name="update"
style="padding:10px;background:#00c6ff;border:none;color:white;">
Update Slide
</button>

</form>

<?php

if(isset($_POST['update'])){

$title = $_POST['title'];
$subtitle = $_POST['subtitle'];

if($_FILES['media']['name']!=""){

$file = $_FILES['media']['name'];
$tmp = $_FILES['media']['tmp_name'];

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

$type = ($ext=="mp4")?"video":"image";

$newName = time().".".$ext;

move_uploaded_file($tmp,"../uploads/".$newName);

mysqli_query($conn,
"UPDATE slider
SET title='$title',
subtitle='$subtitle',
media='$newName',
type='$type'
WHERE id='$id'");

}else{

mysqli_query($conn,
"UPDATE slider
SET title='$title',
subtitle='$subtitle'
WHERE id='$id'");

}

echo "<p style='color:lightgreen;'>Slide updated successfully</p>";

}

?>

<?php include("layout_footer.php"); ?>
