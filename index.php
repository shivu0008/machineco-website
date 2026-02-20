<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<style>

/* HERO SLIDER */

.hero-slider{
position:relative;
height:100vh;
overflow:hidden;
}

.slide{
position:absolute;
width:100%;
height:100%;
opacity:0;
transition:opacity 1s ease-in-out;
}

.slide.active{
opacity:1;
z-index:1;
}

.slide video,
.slide img{
width:100%;
height:100%;
object-fit:cover;
}


/* ARROWS */

.arrow{
position:absolute;
top:50%;
transform:translateY(-50%);
font-size:40px;
color:white;
cursor:pointer;
padding:12px 16px;
background:rgba(0,0,0,0.4);
border-radius:50%;
z-index:5;
transition:0.3s;
}

.arrow:hover{
background:#00c6ff;
}

.left{ left:20px; }
.right{ right:20px; }


/* DOTS */

.dots{
position:absolute;
bottom:25px;
width:100%;
text-align:center;
z-index:5;
}

.dot{
height:12px;
width:12px;
margin:5px;
background:white;
display:inline-block;
border-radius:50%;
cursor:pointer;
transition:0.3s;
}

.dot.active{
background:#00c6ff;
transform:scale(1.2);
}


/* OVERLAY */

.overlay{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.55);
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
color:white;
text-align:center;
}


/* TEXT ANIMATION */

.overlay h1,
.overlay p{
opacity:0;
transform:translateY(60px);
}

.slide.active .overlay h1{
animation:fadeUp 1s ease forwards;
}

.slide.active .overlay p{
animation:fadeUp 1s ease forwards;
animation-delay:0.3s;
}

.overlay h1{
font-size:52px;
margin-bottom:15px;
}

.overlay p{
font-size:20px;
}


@keyframes fadeUp{
0%{
opacity:0;
transform:translateY(60px);
}
100%{
opacity:1;
transform:translateY(0);
}
}


/* FEATURED PRODUCTS */

.section{
padding:80px 60px;
background:#0f172a;
color:white;
}

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:25px;
}

.card{
background:linear-gradient(180deg,#1e293b,#0f172a);
border-radius:14px;
overflow:hidden;
transition:0.4s;
box-shadow:0 0 10px rgba(0,0,0,0.6);
}

.card:hover{
transform:translateY(-10px);
box-shadow:0 0 25px rgba(0,198,255,0.6);
}

.card img{
width:100%;
height:240px;
object-fit:cover;
}

.card-body{
padding:18px;
}

.card-body h3{
color:#fff;
font-size:22px;
}

.card-body p{
color:#00c6ff;
font-size:18px;
font-weight:700;
}

</style>



<!-- HERO SLIDER -->

<div class="hero-slider">

<?php

$result = mysqli_query($conn,
"SELECT * FROM gallery 
WHERE show_in_slider = 1 
ORDER BY id DESC");

$first=true;
$count=0;

while($row=mysqli_fetch_assoc($result)){

$active=$first?"active":"";

$file="uploads/".$row['file_name'];
$type=$row['type'];
$title=$row['title'];

?>

<div class="slide <?php echo $active; ?>">

<?php if($type=="video"){ ?>

<video autoplay muted loop>
<source src="<?php echo $file; ?>">
</video>

<?php } else { ?>

<img src="<?php echo $file; ?>">

<?php } ?>

<div class="overlay">
<h1><?php echo htmlspecialchars($title); ?></h1>
<p>Industrial Machinery Solutions</p>
</div>

</div>

<?php
$first=false;
$count++;
}
?>


<!-- ARROWS -->

<div class="arrow left" onclick="prevSlide()">❮</div>
<div class="arrow right" onclick="nextSlide()">❯</div>


<!-- DOTS -->

<div class="dots">

<?php
for($i=0;$i<$count;$i++){
echo "<span class='dot' onclick='goSlide($i)'></span>";
}
?>

</div>

</div>



<!-- FEATURED PRODUCTS -->

<div class="section">

<h2 style="text-align:center;margin-bottom:50px;font-size:36px;">
Featured Machinery
</h2>

<div class="grid">

<?php

$result = mysqli_query($conn,
"SELECT * FROM products ORDER BY id DESC LIMIT 3");

while($row=mysqli_fetch_assoc($result)){
?>

<div class="card">

<img src="uploads/<?php echo $row['image']; ?>">

<div class="card-body">

<h3><?php echo $row['name']; ?></h3>

<p>₹ <?php echo $row['price']; ?></p>

</div>

</div>

<?php } ?>

</div>
</div>



<script>

let slides=document.querySelectorAll(".slide");
let dots=document.querySelectorAll(".dot");
let current=0;

function showSlide(index){

slides.forEach(slide=>{
slide.classList.remove("active");
});

dots.forEach(dot=>{
dot.classList.remove("active");
});

slides[index].classList.add("active");
dots[index].classList.add("active");

current=index;
}

function nextSlide(){
current++;
if(current>=slides.length){current=0;}
showSlide(current);
}

function prevSlide(){
current--;
if(current<0){current=slides.length-1;}
showSlide(current);
}

function goSlide(index){
showSlide(index);
}

setInterval(nextSlide,5000);

showSlide(0);

</script>


<?php include("includes/footer.php"); ?>