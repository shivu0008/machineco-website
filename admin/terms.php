<?php
session_start();
if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

include("../includes/db.php");
include("layout.php");

$result = mysqli_query($conn,"SELECT * FROM terms_conditions LIMIT 1");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$content = $_POST['content'];

mysqli_query($conn,"
UPDATE terms_conditions SET content='$content'
WHERE id=".$row['id']
);

echo "<script>alert('Terms Updated');</script>";

}
?>

<div class="main">

<div class="topbar">
<h4>Terms & Conditions</h4>
</div>

<form method="POST">

<textarea name="content"
class="form-control mb-3"
rows="15"><?php echo htmlspecialchars($row['content']); ?></textarea>

<button name="update"
class="btn btn-primary">
Update Terms
</button>

</form>

</div>