<?php
session_start();
include("../includes/db.php");

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM admin_users WHERE username='$username'");

    if(mysqli_num_rows($query) > 0){

        $row = mysqli_fetch_assoc($query);

        if(password_verify($password, $row['password'])){

            $_SESSION['admin'] = $username;
            header("Location: dashboard.php");
            exit;

        }else{
            $error = "Incorrect password";
        }

    }else{
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>MachineCo Admin</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins,sans-serif;
}

/* Animated Gradient Background */

body{

height:100vh;

display:flex;
justify-content:center;
align-items:center;

background: linear-gradient(-45deg,
#0f2027,
#203a43,
#2c5364,
#1c1c1c);

background-size:400% 400%;

animation:gradientBG 12s ease infinite;

}

@keyframes gradientBG{

0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}

}

/* Glass Container */

.login-box{

width:380px;

padding:40px;

border-radius:20px;

background:rgba(255,255,255,0.08);

backdrop-filter:blur(20px);

box-shadow:
0 0 40px rgba(0,0,0,0.4);

animation:fadeIn 1s ease;

}

@keyframes fadeIn{

from{
opacity:0;
transform:translateY(40px);
}
to{
opacity:1;
transform:translateY(0);
}

}

/* Title */

.title{

color:white;

font-size:28px;

font-weight:600;

text-align:center;

margin-bottom:5px;

}

.subtitle{

color:#ccc;

text-align:center;

margin-bottom:30px;

}

/* Floating Input */

.input-group{

position:relative;
margin-bottom:25px;

}

.input{

width:100%;

padding:12px;

background:transparent;

border:none;

border-bottom:2px solid #aaa;

color:white;

font-size:15px;

outline:none;

transition:0.3s;

}

.input:focus{

border-color:#00c6ff;

}

/* Button */

.btn{

width:100%;

padding:12px;

border:none;

border-radius:30px;

background:linear-gradient(90deg,#00c6ff,#0072ff);

color:white;

font-size:16px;

font-weight:600;

cursor:pointer;

transition:0.3s;

}

.btn:hover{

transform:scale(1.05);

box-shadow:0 0 20px rgba(0,198,255,0.6);

}

/* Error */

.error{

background:rgba(255,0,0,0.2);

color:#ffb3b3;

padding:10px;

border-radius:10px;

margin-bottom:20px;

text-align:center;

}

/* Footer */

.footer{

color:#aaa;

text-align:center;

margin-top:20px;

font-size:13px;

}

.password-group{
position:relative;
}

.toggle-eye{

position:absolute;

right:10px;

top:50%;

transform:translateY(-50%);

cursor:pointer;

color:#aaa;

/* font-size:18px; */

transition:0.3s;

}

.toggle-eye:hover{

color:#00c6ff;
transform: translateY(-50%) scale(1.15);

}


</style>

</head>

<body>

<div class="login-box">

<div class="title">MachineCo</div>

<div class="subtitle">Admin Panel</div>

<?php if(isset($error)){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="input-group">
<input type="text"
name="username"
class="input"
placeholder="Username"
required>
</div>

<div class="input-group password-group">

<input type="password"
name="password"
id="password"
class="input"
placeholder="Password"
required>

<span class="toggle-eye" onclick="togglePassword()">

<!-- Eye Icon -->
<svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg"
width="22" height="22" fill="none"
stroke="currentColor" stroke-width="2"
viewBox="0 0 24 24">

<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
<circle cx="12" cy="12" r="3"/>

</svg>

<!-- Eye Slash Icon -->
<svg id="eyeClose"
xmlns="http://www.w3.org/2000/svg"
width="22"
height="22"
fill="none"
stroke="currentColor"
stroke-width="2"
viewBox="0 0 24 24"
style="display:none;">

<path d="M17.94 17.94A10.94 10.94 0 0 1 12 20
C5 20 1 12 1 12a21.77 21.77 0 0 1 5.06-6.94"/>

<path d="M1 1l22 22"/>

</svg>

</span>

</div>



<button class="btn" name="login">
Login
</button>

</form>

<div class="footer">
Industrial Machinery System
</div>

</div>

<script>

function togglePassword(){

var password = document.getElementById("password");

var eyeOpen = document.getElementById("eyeOpen");

var eyeClose = document.getElementById("eyeClose");

if(password.type === "password"){

password.type = "text";

eyeOpen.style.display = "none";
eyeClose.style.display = "block";

}else{

password.type = "password";

eyeOpen.style.display = "block";
eyeClose.style.display = "none";

}

}

</script>


</body>
</html>
