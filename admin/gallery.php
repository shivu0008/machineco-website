<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");
include("layout.php");
?>

<div class="container-fluid">

<!-- TOP BAR -->
<div class="topbar mb-4">
    <h3>Gallery Management</h3>

    <a href="add_gallery.php" class="btn btn-primary">
        + Add Media
    </a>
</div>


<!-- GALLERY TABLE -->

<div class="card shadow-lg border-0 bg-dark text-light"
style="
background: rgba(255, 225, 225, 0.05);
backdrop-filter: blur(10px);
border-radius: 15px;
">

<div class="card-body">

<table class="table table-dark table-hover align-middle"
style="
background: transparent;
color: white;">

<thead style="
background : rgba(0, 198, 255, 0.15);">
<tr>
<th>ID</th>
<th>Preview</th>
<th>Title</th>
<th>Type</th>
<th>Date</th>
<th>Slider</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php

$result = mysqli_query($conn,"SELECT * FROM gallery ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>


<!-- MEDIA PREVIEW -->

<td>

<?php if($row['type']=="image"){ ?>

<img src="../uploads/<?php echo $row['file_name']; ?>"
style="width:80px;height:60px;object-fit:cover;border-radius:8px;">

<?php } else { ?>

<video width="100" height="60">
<source src="../uploads/<?php echo $row['file_name']; ?>">
</video>

<?php } ?>

</td>


<td>
<?php echo $row['title']; ?>
</td>


<td>
<span class="badge bg-info">
<?php echo ucfirst($row['type']); ?>
</span>
</td>


<td>
<?php echo date("d M Y", strtotime($row['created_at'])); ?>
</td>

<td>

<?php if($row['show_in_slider']==1){ ?>

<span class="badge bg-success">ON</span>

<a href="toggle_slider.php?id=<?php echo $row['id']; ?>&status=0"
class="btn btn-sm btn-warning ms-2">
Disable
</a>

<?php } else { ?>

<span class="badge bg-secondary">OFF</span>

<a href="toggle_slider.php?id=<?php echo $row['id']; ?>&status=1"
class="btn btn-sm btn-success ms-2">
Enable
</a>

<?php } ?>

</td>


<td>

<a href="edit_gallery.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-info">
Edit
</a>

<a href="delete_gallery.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this media?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

</div>