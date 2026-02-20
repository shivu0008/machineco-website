<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>MachineCo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* ===== GLOBAL RESET ===== */

body{
margin:0;
padding:0;
font-family:'Segoe UI', sans-serif;
background:#0f172a;
color:white;
}


/* ===== HEADER MAIN ===== */

.header{
position:fixed;
top:0;
width:100%;
z-index:9999;

padding:15px 40px;

display:flex;
justify-content:space-between;
align-items:center;

/* GLASS EFFECT */
background:linear-gradient(
90deg,
rgba(15,23,42,0.95),
rgba(15,23,42,0.75),
rgba(15,23,42,0.95)
);

backdrop-filter: blur(10px);

border-bottom:1px solid rgba(0,198,255,0.25);

transition:0.4s ease;
}


/* ===== LOGO ===== */

/* LOGO BASE */

.logo{

font-size:28px;
font-weight:700;

letter-spacing:1px;

color:white;

position:relative;

cursor:pointer;

}


/* GLOW EFFECT */

.glow-logo{

animation:logoReveal 1.5s ease forwards;

opacity:0;

}


/* LETTER HIGHLIGHT */

.glow-logo span{

color:#00c6ff;

text-shadow:
0 0 5px #00c6ff,
0 0 10px #00c6ff,
0 0 20px #00c6ff;

animation:glowPulse 2s infinite alternate;

}


/* REVEAL ANIMATION */

@keyframes logoReveal{

0%{

opacity:0;
transform:translateY(-30px);

}

100%{

opacity:1;
transform:translateY(0);

}

}


/* GLOW PULSE */

@keyframes glowPulse{

0%{

text-shadow:
0 0 5px #00c6ff,
0 0 10px #00c6ff;

}

100%{

text-shadow:
0 0 10px #00c6ff,
0 0 20px #00c6ff,
0 0 40px #00c6ff;

}

}


/* HOVER EFFECT */

.logo:hover{

color:#00c6ff;

transform:scale(1.05);

transition:0.3s;

}


/* ===== NAV ===== */

.nav{
display:flex;
gap:30px;
align-items:center;
}

.nav a{

color:white;
text-decoration:none;
font-size:16px;
font-weight:500;

position:relative;

transition:0.3s;

}


/* underline animation */

.nav a::after{

content:'';
position:absolute;
left:0;
bottom:-5px;

width:0%;
height:2px;

background:#00c6ff;

transition:0.3s;

}

.nav a:hover::after{

width:100%;

}

.nav a:hover{

color:#00c6ff;

}


/* ===== MOBILE MENU ===== */

.menu-btn{

display:none;
font-size:28px;
cursor:pointer;
color:#00c6ff;

}


/* ===== MOBILE STYLE ===== */

@media(max-width:768px){

.header{

padding:15px 20px;

}

.nav{

position:absolute;

top:70px;
right:0;

background:#0f172a;

width:100%;

flex-direction:column;

text-align:center;

padding:20px;

display:none;

}

.nav.show{

display:flex;

}

.menu-btn{

display:block;

}

}


/* ===== SCROLL EFFECT ===== */

.header.scrolled{

background:linear-gradient(
90deg,
rgba(15,23,42,1),
rgba(15,23,42,0.95),
rgba(15,23,42,1)
);

box-shadow:0 0 20px rgba(0,198,255,0.35);

}

</style>

</head>

<body>


<!-- HEADER -->

<div class="header" id="header">

<div class="logo glow-logo">
<span>M</span>achine<span>C</span>o
</div>

<div class="menu-btn" onclick="toggleMenu()">
☰
</div>

<div class="nav" id="nav">

<a href="index.php">Home</a>

<a href="products.php">Products</a>

<a href="about.php">About</a>

<a href="partners.php">Partners</a>

<a href="career.php">Career</a>

<a href="gallery.php">Gallery</a>

<a href="blog.php">Blog</a>

<a href="contact.php">Contact</a>

<a href="privacy.php">Privacy</a>
<a href="terms.php">Terms</a>

</div>

</div>


<!-- SPACING FOR FIXED HEADER -->

<div style="height:80px;"></div>


<script>

/* MOBILE MENU */

function toggleMenu(){

document.getElementById("nav").classList.toggle("show");

}


/* SCROLL EFFECT */

window.addEventListener("scroll", function(){

let header = document.getElementById("header");

if(window.scrollY > 50){

header.classList.add("scrolled");

}else{

header.classList.remove("scrolled");

}

});

</script>