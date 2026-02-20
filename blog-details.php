<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<?php
$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM blogs WHERE id=$id");
$blog = mysqli_fetch_assoc($result);
?>

<style>

.blog-details{
padding:80px 50px;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
min-height:100vh;
}

.blog-details img{
width:100%;
max-height:400px;
object-fit:cover;
margin-bottom:30px;
}

</style>

<div class="blog-details">

<h2><?php echo $blog['title']; ?></h2>

<p class="text-muted">
<?php echo date("d M Y",strtotime($blog['created_at'])); ?>
</p>

<img src="uploads/<?php echo $blog['image']; ?>">

<p>
<?php echo nl2br($blog['content']); ?>
</p>

</div>

<?php include("includes/footer.php"); ?>