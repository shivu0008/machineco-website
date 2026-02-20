<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

if(isset($_POST['upload'])){

    $title = $_POST['title'];
    $type = $_POST['type'];

    $file = $_FILES['media']['name'];
    $tmp = $_FILES['media']['tmp_name'];

    $newName = time() . "_" . $file;

    move_uploaded_file($tmp, "../uploads/" . $newName);

    mysqli_query($conn,"
    INSERT INTO gallery(title,file_name,type)
    VALUES('$title','$newName','$type')
    ");

    header("Location: gallery.php");
}
?>

<?php include("layout.php"); ?>


<div class="container-fluid mt-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Upload Media</h2>

<a href="gallery.php" class="btn btn-secondary">
← Back
</a>

</div>


<div class="card shadow-lg border-0"
style="
background: rgba(255,255,255,0.05);
backdrop-filter: blur(10px);
border-radius:15px;
max-width:600px;
">

<div class="card-body">


<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">Media Title</label>

<input type="text"
name="title"
class="form-control"
required>

</div>


<div class="mb-3">

<label class="form-label">Media Type</label>

<select name="type"
class="form-control"
required>

<option value="">Select Type</option>

<option value="image">Image</option>

<option value="video">Video</option>

</select>

</div>


<div class="mb-3">

<label class="form-label">Upload File</label>

<input type="file"
name="media"
class="form-control"
required>

</div>


<div class="mb-3">

<img id="preview"
style="
width:100%;
display:none;
border-radius:10px;
margin-top:10px;
">

<video id="videoPreview"
controls
style="
width:100%;
display:none;
border-radius:10px;
margin-top:10px;
"></video>

</div>


<button type="submit"
name="upload"
class="btn btn-info w-100">

Upload Media

</button>

</form>


</div>
</div>

</div>


<script>

const input = document.querySelector("input[name='media']");
const preview = document.getElementById("preview");
const videoPreview = document.getElementById("videoPreview");

input.onchange = evt => {

const file = evt.target.files[0];

if(file){

const url = URL.createObjectURL(file);

if(file.type.startsWith("image")){

preview.src = url;
preview.style.display = "block";

videoPreview.style.display = "none";

}

else if(file.type.startsWith("video")){

videoPreview.src = url;
videoPreview.style.display = "block";

preview.style.display = "none";

}

}

};

</script>


<?php include("layout-footer.php"); ?>