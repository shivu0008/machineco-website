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
    <h3>Partners Management</h3>

    <a href="add_partner.php" class="btn btn-primary">
        + Add Partner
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

<thead style="background: rgba(0,198,255,0.15);">
<tr>
<th>ID</th>
<th>Logo</th>
<th>Name</th>
<th>Category</th>
<th>Date</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php

$result = mysqli_query($conn,
"SELECT * FROM partners ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="../uploads/<?php echo $row['logo']; ?>"
style="
width:80px;
height:60px;
object-fit:contain;
background:black;
padding:5px;
border-radius:8px;
">
</td>

<td><?php echo $row['name']; ?></td>

<td>
<span class="badge bg-info">
<?php echo $row['category']; ?>
</span>
</td>

<td>
<?php echo date("d M Y", strtotime($row['created_at'])); ?>
</td>

<td>

<a href="edit_partner.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-info">
Edit
</a>

<a href="delete_partner.php?id=<?php echo $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this partner?')">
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