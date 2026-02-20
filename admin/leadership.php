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

<div class="topbar mb-4">
    <h3>Leadership Management</h3>

    <a href="add_leadership.php" class="btn btn-primary">
        + Add Leader
    </a>
</div>


<div class="card shadow-lg border-0 bg-dark text-light"
style="
background: rgba(255,255,255,0.05);
backdrop-filter: blur(10px);
border-radius: 15px;
">

<div class="card-body">

<table class="table table-dark table-hover align-middle">

<thead style="background: rgba(0,198,255,0.2);">

<tr>
<th>ID</th>
<th>Photo</th>
<th>Name</th>
<th>Designation</th>
<th>Actions</th>
</tr>

</thead>

<tbody>

<?php

$result = mysqli_query($conn,"SELECT * FROM leadership ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="../uploads/<?php echo $row['photo']; ?>"
style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
</td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['designation']; ?></td>

<td>

<a href="edit_leadership.php?id=<?php echo $row['id']; ?>"
class="btn btn-info btn-sm">
Edit
</a>

<a href="delete_leadership.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete leader?')">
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