<!DOCTYPE html>
<html>
<head>

<title>MachineCo Admin</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
margin:0;
font-family:Segoe UI;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
}

/* SIDEBAR */

.sidebar{

width:250px;
height:100vh;

position:fixed;

background:linear-gradient(180deg,#020024,#090979,#00d4ff);

padding-top:20px;

}

.sidebar h3{

text-align:center;
margin-bottom:30px;
font-weight:bold;

}

.sidebar a{

display:block;

padding:12px 20px;

color:white;

text-decoration:none;

transition:0.3s;

}

.sidebar a:hover{

background:rgba(255,255,255,0.15);

padding-left:30px;

}

/* CONTENT */

.main{

margin-left:250px;
padding:20px;

}

/* TOPBAR */

.topbar{

display:flex;
justify-content:space-between;
align-items:center;

background:rgba(0,0,0,0.3);

padding:12px 20px;

border-radius:10px;

margin-bottom:20px;

}

/* CARD */

.card-box{

background:rgba(255,255,255,0.05);

padding:20px;

border-radius:12px;

transition:0.3s;

}

.card-box:hover{

transform:translateY(-5px);

box-shadow:0 0 20px rgba(0,198,255,0.5);

}

.stat{

font-size:30px;
color:#00c6ff;

}

</style>

</head>
<body></body>