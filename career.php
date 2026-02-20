<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<?php

if(isset($_POST['submit'])){

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$role = $_POST['role'];
$message = $_POST['message'];

mysqli_query($conn,"
INSERT INTO career_applications
(name,email,phone,role,message)
VALUES
('$name','$email','$phone','$role','$message')
");

echo "<script>
alert('Application submitted successfully');
window.location='career.php';
</script>";
}
?>

<style>

.career-section{
padding:80px 50px;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
min-height:100vh;
color:white;
}

.career-title{
text-align:center;
font-size:38px;
margin-bottom:50px;
}

.career-form{
max-width:700px;
margin:auto;
background:rgba(255,255,255,0.05);
padding:40px;
border-radius:20px;
box-shadow:0 0 40px rgba(0,198,255,0.3);
}

.career-form input,
.career-form textarea,
.career-form select{
width:100%;
padding:12px;
margin-bottom:20px;
border:none;
border-radius:8px;
background:#0f172a;
color:white;
}

.career-form button{
width:100%;
padding:12px;
background:#00c6ff;
border:none;
border-radius:8px;
font-weight:bold;
transition:0.3s;
}

.career-form button:hover{
background:#0099cc;
}

</style>

<div class="career-section">

<h2 class="career-title">Career / Employees / Training</h2>

<div class="career-form">

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<select name="role" required>
<option value="">Select Application Type</option>
<option value="Career Opportunity">Career Opportunity</option>
<option value="Employee Application">Employee Application</option>
<option value="Training Program">Training Program</option>
</select>

<textarea name="message" rows="5" placeholder="Write your message..."></textarea>

<button type="submit" name="submit">Submit Application</button>

</form>

</div>

</div>

<?php include("includes/footer.php"); ?>