<?php include("includes/header.php"); ?>
<div style="height:80px;"></div>

<?php include("includes/db.php"); ?>

<style>

.container{

padding:60px;
background:#0f172a;
min-height:100vh;
color:white;

}

.title{

text-align:center;
font-size:36px;
margin-bottom:40px;

}

/* Product Grid */

.grid{

display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:25px;

}

/* Card */

.card{

background:linear-gradient(180deg,#1e293b,#0f172a);
border-radius:14px;
overflow:hidden;
transition:0.4s;
box-shadow:0 0 10px rgba(0,0,0,0.6);

}

.card:hover{

transform:translateY(-10px);
box-shadow:0 0 20px rgba(0,198,255,0.4);

}

.card img{

width:100%;
height:260px;
object-fit:cover;

filter: brightness(0.85) contrast(1.1);

transition: 0.4s;

}

.card:hover img{

filter: brightness(1) contrast(1.2);

}

.card-body{
padding:18px;
background: linear-gradient(
    180deg,
    rgba(30,41,59,0.95),
    rgba(15,23,42,1)
);
}

/* PRODUCT TITLE */
.card-body h3{
color: #ffffff;
font-size:22px;
font-weight: 600;    
margin-bottom:8px;

text-shadow: 0 0 6px rgba(0,198,255,0.4);
letter-spacing: 0.5px;
}

/* Product Price */

.card-body p{
    color: #00c6ff;
    font-size:18px;
    font-weight: 700;

    text-shadow: 0 0 8px rgba(0,198,255,0.6);
}

.price{

margin-top:10px;
color:#00c6ff;
font-weight:bold;
font-size:18px;

}

</style>

<div class="container">

<div class="title">Our Machinery Products</div>

<div class="grid">

<?php

$result = mysqli_query($conn,
"SELECT * FROM products ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)){

?>

<div class="card">

<img src="uploads/<?php echo $row['image']; ?>">

<div class="card-body">

<h3><?php echo $row['name']; ?></h3>

<p><?php echo $row['description']; ?></p>

<div class="price">
₹ <?php echo $row['price']; ?>
</div>

</div>

</div>

<?php
}
?>

</div>

</div>

<?php include("includes/footer.php"); ?>
