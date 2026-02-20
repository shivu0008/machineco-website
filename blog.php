<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<style>

.blog-section{
padding:80px 50px;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
min-height:100vh;
color:white;
}

.blog-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:30px;
}

.blog-card{
background:rgba(255,255,255,0.05);
border-radius:15px;
overflow:hidden;
cursor:pointer;
transition:0.3s;
}

.blog-card:hover{
transform:translateY(-8px);
box-shadow:0 0 30px rgba(0,198,255,0.5);
}

.blog-card img{
width:100%;
height:200px;
object-fit:cover;
}

.blog-content{
padding:20px;
}

</style>

<div class="blog-section">

<h2 class="text-center mb-5">Our Blogs</h2>

<div class="blog-grid">

<?php
$result = mysqli_query($conn,"SELECT * FROM blogs ORDER BY id DESC");

while($row=mysqli_fetch_assoc($result)){
?>

<div class="blog-card"
onclick="window.location='blog-details.php?id=<?php echo $row['id']; ?>'">

<img src="uploads/<?php echo $row['image']; ?>">

<div class="blog-content">

<h4><?php echo $row['title']; ?></h4>

<p>
<?php echo substr(strip_tags($row['content']),0,100); ?>...
</p>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include("includes/footer.php"); ?>