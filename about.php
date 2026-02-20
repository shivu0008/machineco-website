<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<style>

/* ===== HERO SECTION ===== */

.about-hero{
height:50vh;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
display:flex;
align-items:center;
justify-content:center;
text-align:center;
color:white;
}

.about-hero h1{
font-size:48px;
letter-spacing:2px;
}


/* ===== MISSION & VISION ===== */

.about-section{
padding:80px 60px;
background:#0f172a;
color:white;
}

.about-box{
background:rgba(255,255,255,0.05);
padding:40px;
border-radius:18px;
box-shadow:0 0 25px rgba(0,198,255,0.2);
transition:0.4s;
}

.about-box:hover{
transform:translateY(-10px);
box-shadow:0 0 40px rgba(0,198,255,0.6);
}

.about-box h2{
color:#00c6ff;
margin-bottom:20px;
}

.about-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
gap:40px;
}


/* ===== LEADERSHIP ===== */

.leadership-section{
padding:100px 60px;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
text-align:center;
}

.leadership-title{
font-size:40px;
margin-bottom:60px;
letter-spacing:1px;
}

.leadership-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:40px;
}

.leader-card{
background:rgba(255,255,255,0.05);
border-radius:20px;
overflow:hidden;
transition:0.4s;
box-shadow:0 0 20px rgba(0,198,255,0.2);
}

.leader-card:hover{
transform:translateY(-12px);
box-shadow:0 0 40px rgba(0,198,255,0.6);
}

.leader-image{
width:100%;
height:300px;
overflow:hidden;
}

.leader-image img{
width:100%;
height:100%;
object-fit:cover;
transition:0.5s;
}

.leader-card:hover img{
transform:scale(1.1);
}

.leader-info{
padding:25px;
background:rgba(0,0,0,0.5);
}

.leader-info h3{
font-size:22px;
margin-bottom:8px;
}

.leader-info p{
color:#00c6ff;
font-weight:600;
}

</style>



<!-- HERO -->

<div class="about-hero">
<h1>About Us</h1>
</div>



<!-- MISSION & VISION -->

<div class="about-section">

<?php
$data = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM about_content LIMIT 1")
);
?>

<div class="about-grid">

<div class="about-box">
<h2>Our Mission</h2>
<p><?php echo nl2br($data['mission']); ?></p>
</div>

<div class="about-box">
<h2>Our Vision</h2>
<p><?php echo nl2br($data['vision']); ?></p>
</div>

</div>

</div>



<!-- LEADERSHIP -->

<div class="leadership-section">

<h2 class="leadership-title">Our Leadership</h2>

<div class="leadership-grid">

<?php

$result = mysqli_query($conn,
"SELECT * FROM leadership ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="leader-card">

<div class="leader-image">
<img src="uploads/<?php echo $row['photo']; ?>">
</div>

<div class="leader-info">
<h3><?php echo htmlspecialchars($row['name']); ?></h3>
<p><?php echo htmlspecialchars($row['designation']); ?></p>
</div>

</div>

<?php } ?>

</div>

</div>


<?php include("includes/footer.php"); ?>