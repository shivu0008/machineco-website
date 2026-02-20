<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<style>

.partners-section{
padding:80px 50px;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
min-height:100vh;
color:white;
}

.section-title{
font-size:36px;
margin-bottom:40px;
text-align:center;
}

/* CATEGORY TITLE */

.category-title{
font-size:26px;
margin:50px 0 20px 0;
border-left:5px solid #00c6ff;
padding-left:15px;
}

/* GRID */

.partner-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
}

/* CARD */

.partner-card{

background:rgba(255,255,255,0.05);

border-radius:15px;

padding:20px;

cursor:pointer;

transition:0.3s;

display:flex;

flex-direction:column;

align-items:center;

justify-content:center;

min-height:240px;

box-shadow:0 0 20px rgba(0,198,255,0.15);

}

.partner-card:hover{

transform:translateY(-8px);

box-shadow:0 0 35px rgba(0,198,255,0.5);

}

/* LOGO BOX */

.partner-logo{

width:180px;
height:120px;

background:#0f172a;

border-radius:10px;

display:flex;

align-items:center;

justify-content:center;

padding:10px;

margin-bottom:15px;

}

/* LOGO IMAGE */

.partner-logo img{

max-width:100%;

max-height:100%;

object-fit:contain;

}

/* NAME */

.partner-name{

font-size:20px;

font-weight:600;

text-align:center;

}

/* EMPTY MESSAGE */

.empty{
opacity:0.6;
padding:20px;
}

</style>



<div class="partners-section">

<h2 class="section-title">Business Partners</h2>


<?php

/* STEP 1: GET ALL DISTINCT CATEGORIES DYNAMICALLY */

$categoryQuery = mysqli_query($conn,
"SELECT DISTINCT category FROM partners ORDER BY category ASC");


/* STEP 2: LOOP THROUGH EACH CATEGORY */

if(mysqli_num_rows($categoryQuery) > 0){

while($catRow = mysqli_fetch_assoc($categoryQuery)){

$cat = $catRow['category'];

?>

<h3 class="category-title">
<?php echo htmlspecialchars($cat); ?>
</h3>

<div class="partner-grid">

<?php

/* STEP 3: FETCH PARTNERS OF THIS CATEGORY */

$result = mysqli_query($conn,
"SELECT * FROM partners WHERE category='$cat' ORDER BY id DESC");


if(mysqli_num_rows($result)==0){

echo "<div class='empty'>No partners added yet</div>";

}else{

while($row=mysqli_fetch_assoc($result)){

$logoPath = "uploads/".$row['logo'];

?>

<div class="partner-card"
onclick="window.location='partner-details.php?id=<?php echo $row['id']; ?>'">

<div class="partner-logo">

<img src="<?php echo $logoPath; ?>" alt="Partner Logo">

</div>

<div class="partner-name">

<?php echo htmlspecialchars($row['name']); ?>

</div>

</div>

<?php
}
}
?>

</div>

<?php
}
}else{

echo "<div class='empty' style='text-align:center'>No partners available</div>";

}
?>

</div>


<?php include("includes/footer.php"); ?>