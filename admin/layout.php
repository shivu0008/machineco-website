<?php
if(!isset($_SESSION)){
session_start();
}

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>MachineCo Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
margin:0;
font-family:Segoe UI;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
}


/* SIDEBAR */

.sidebar{

position:fixed;
left:0;
top:0;

width:240px;
height:100vh;

background:rgba(0,0,0,0.6);
backdrop-filter:blur(10px);

padding-top:20px;

/* FIX: ENABLE SCROLL */
overflow-y:auto;
overflow-x:hidden;

display:flex;
flex-direction:column;

}


/* SIDEBAR SCROLLBAR */

.sidebar::-webkit-scrollbar{
width:6px;
}

.sidebar::-webkit-scrollbar-thumb{
background:#00c6ff;
border-radius:10px;
}


/* SIDEBAR TITLE */

.sidebar h4{

text-align:center;
margin-bottom:30px;
color:#00c6ff;

}


/* SIDEBAR LINKS */

.sidebar a{

display:block;
padding:15px 20px;
color:white;
text-decoration:none;
transition:0.3s;

}

.sidebar a:hover{

background:#00c6ff;
color:black;

}


/* LOGOUT BUTTON FIXED AT BOTTOM */

.logout-link{

margin-top:auto;
color:#ff4d4d !important;

}

.logout-link:hover{

background:#ff4d4d !important;
color:white !important;

}


/* CONTENT */

.content{

margin-left:240px;
padding:20px;

}


/* TOPBAR */

.topbar{

display:flex;
justify-content:space-between;
background:rgba(0,0,0,0.4);
padding:15px;
border-radius:10px;
margin-bottom:20px;

}

</style>

</head>
<body>


<!-- SIDEBAR -->

<div class="sidebar">

<h4>MachineCo Admin</h4>

<a href="dashboard.php">Dashboard</a>

<a href="products.php">Products</a>

<a href="slider.php">Slider</a>

<a href="leadership.php">Leadership</a>

<a href="partners.php">Partners</a>

<a href="career.php">Career</a>

<a href="gallery.php">Gallery</a>

<a href="blogs.php">Blogs</a>

<a href="contact.php">Contact</a>

<a href="privacy.php">Privacy Policy</a>
<a href="terms.php">Terms & Conditions</a>

<!-- LOGOUT AT BOTTOM -->
<a href="logout.php" class="logout-link">Logout</a>

</div>


<!-- CONTENT START -->

<div class="content">

<div class="topbar">

<div>
Welcome, <strong><?php echo $_SESSION['admin']; ?></strong>
</div>

<div>
Admin Panel
</div>

</div>