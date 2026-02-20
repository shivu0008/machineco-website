<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<?php
$result = mysqli_query($conn,"SELECT * FROM terms_conditions LIMIT 1");
$row = mysqli_fetch_assoc($result);
?>

<div style="padding:80px 50px;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
min-height:100vh;">

<h2>Terms & Conditions</h2>

<div style="margin-top:20px;">
<?php echo nl2br(htmlspecialchars($row['content'])); ?>
</div>

</div>

<?php include("includes/footer.php"); ?>