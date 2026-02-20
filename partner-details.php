<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<?php

if(!isset($_GET['id'])){
echo "Partner not found";
exit();
}

$id = intval($_GET['id']);

$result = mysqli_query($conn,
"SELECT * FROM partners WHERE id=$id");

$partner = mysqli_fetch_assoc($result);

if(!$partner){
echo "Partner not found";
exit();
}

?>

<style>

.details-section{
padding:80px 50px;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
min-height:100vh;
color:white;
}

.details-card{
max-width:900px;
margin:auto;
background:rgba(255,255,255,0.05);
border-radius:20px;
padding:40px;
box-shadow:0 0 40px rgba(0,198,255,0.3);
text-align:center;
}

.details-card img{
width:220px;
height:160px;
object-fit:contain;
background:#0f172a;
padding:15px;
border-radius:12px;
margin-bottom:25px;
}

.details-name{
font-size:32px;
margin-bottom:10px;
}

.details-category{
color:#00c6ff;
font-size:18px;
margin-bottom:20px;
}

.details-desc{
font-size:17px;
opacity:0.85;
line-height:1.6;
}

</style>

<div class="details-section">

<div class="details-card">

<img src="uploads/<?php echo $partner['logo']; ?>">

<div class="details-name">
<?php echo $partner['name']; ?>
</div>

<div class="details-category">
<?php echo $partner['category']; ?>
</div>

<div class="details-desc">
<?php echo $partner['description']; ?>
</div>

</div>

</div>

<?php include("includes/footer.php"); ?>