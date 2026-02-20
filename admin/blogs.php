<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

include("../includes/db.php");
include("layout.php");
?>

<div class="main">

<div class="topbar mb-4 d-flex justify-content-between align-items-center">
<h4>Blog Management</h4>
<a href="add_blog.php" class="btn btn-primary">
+ Add Blog
</a>
</div>

<div class="card bg-dark text-light shadow-lg border-0"
style="background: rgba(255,255,255,0.05); border-radius:15px;">

<div class="card-body">

<table class="table table-dark table-hover align-middle">

<thead style="background: rgba(0,198,255,0.15);">
<tr>
<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Date</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php
$result = mysqli_query($conn,"SELECT * FROM blogs ORDER BY id DESC");

while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="../uploads/<?php echo $row['image']; ?>"
style="width:80px;height:60px;object-fit:cover;border-radius:8px;">
</td>

<td>
<?php echo htmlspecialchars($row['title']); ?>
</td>

<td>
<?php echo date("d M Y", strtotime($row['created_at'])); ?>
</td>

<td>

<a href="edit_blog.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-info me-2">
Edit
</a>

<a href="delete_blog.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Are you sure you want to delete this blog?')">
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

<?php include("layout/footer.php"); ?>