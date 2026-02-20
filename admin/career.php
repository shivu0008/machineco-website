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

<div class="topbar mb-4">
<h4>Career / Employees / Training Applications</h4>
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
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Application Type</th>
<th>Message</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php

$result = mysqli_query($conn,
"SELECT * FROM career_applications ORDER BY id DESC");

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['phone']); ?></td>
<td>
<span class="badge bg-info">
<?php echo htmlspecialchars($row['role']); ?>
</span>
</td>
<td style="max-width:250px;">
<?php echo htmlspecialchars($row['message']); ?>
</td>
<td>
<?php echo date("d M Y",strtotime($row['created_at'])); ?>
</td>
</tr>

<?php
}
}else{
?>

<tr>
<td colspan="7" class="text-center">
No applications found
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

</div>

<?php include("layout/footer.php"); ?>