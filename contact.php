<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<?php

if(isset($_POST['submit'])){

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$message = $_POST['message'];

mysqli_query($conn,
"INSERT INTO contact_messages(name,email,phone,subject,message)
VALUES('$name','$email','$phone','$subject','$message')");

$success = "Message sent successfully!";
}

?>

<style>

.contact-section{
padding:80px 40px;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
min-height:100vh;
color:white;
}

.contact-card{
background:rgba(255,255,255,0.05);
padding:30px;
border-radius:15px;
backdrop-filter:blur(10px);
box-shadow:0 0 25px rgba(0,198,255,0.2);
}
.form-control{

background:#020617;

border:1px solid rgba(0,198,255,0.5);

color:white;

padding:12px;

font-size:16px;

border-radius:8px;

transition:0.3s;

}


/* PLACEHOLDER COLOR FIX */

.form-control::placeholder{

color:#9fdfff;   /* light blue */

opacity:1;

}


/* FOR ALL BROWSERS */

.form-control::-webkit-input-placeholder{
color:#9fdfff;
}

.form-control:-ms-input-placeholder{
color:#9fdfff;
}

.form-control::-ms-input-placeholder{
color:#9fdfff;
}


/* FOCUS EFFECT */

.form-control:focus{

background:#020617;

border:1px solid #00c6ff;

box-shadow:0 0 12px rgba(0,198,255,0.6);

color:white;

}
.btn-contact{
background:linear-gradient(45deg,#00c6ff,#0072ff);
border:none;
color:white;
padding:10px 25px;
border-radius:8px;
}

</style>

<div class="contact-section">

<div class="container">

<h2 class="text-center mb-5">Contact Us</h2>

<?php if(isset($success)){ ?>
<div class="alert alert-success">
<?php echo $success; ?>
</div>
<?php } ?>

<div class="row">

<div class="col-md-6">

<div class="contact-card">

<form method="POST">

<input type="text" name="name"
class="form-control mb-3"
placeholder="Your Name" required>

<input type="email" name="email"
class="form-control mb-3"
placeholder="Your Email" required>

<input type="text" name="phone"
class="form-control mb-3"
placeholder="Phone Number" required>

<input type="text" name="subject"
class="form-control mb-3"
placeholder="Subject" required>

<textarea name="message"
class="form-control mb-3"
placeholder="Message"
rows="5" required></textarea>

<button type="submit"
name="submit"
class="btn btn-contact">

Send Message

</button>

</form>

</div>

</div>

<div class="col-md-6">

<div class="contact-card">

<h4>Our Location</h4>

<iframe
width="100%"
height="300"
style="border:0"
loading="lazy"
allowfullscreen
src="https://maps.google.com/maps?q=india&t=&z=13&ie=UTF8&iwloc=&output=embed">
</iframe>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>