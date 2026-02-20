<footer class="footer">

<div class="footer-container">

<!-- COLUMN 1 -->
<div class="footer-col">

<h3 class="footer-logo">
<span>M</span>achine<span>C</span>o
</h3>

<p class="footer-text">
Leading industrial machinery solutions delivering innovation, reliability and performance for modern industries.
</p>

<div class="social-icons">
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-instagram"></i></a>
<a href="#"><i class="bi bi-linkedin"></i></a>
<a href="#"><i class="bi bi-youtube"></i></a>
</div>

</div>

<!-- COLUMN 2 -->
<div class="footer-col">

<h4>Quick Links</h4>

<ul>
<li><a href="index.php">Home</a></li>
<li><a href="products.php">Products</a></li>
<li><a href="about.php">About</a></li>
<li><a href="partners.php">Partners</a></li>
<li><a href="gallery.php">Gallery</a></li>
<li><a href="career.php">Career</a></li>
<li><a href="blogs.php">Blog</a></li>
<li><a href="contact.php">Contact</a></li>
</ul>

</div>

<!-- COLUMN 3 -->
<div class="footer-col">

<h4>Legal</h4>

<ul>
<li><a href="privacy.php">Privacy Policy</a></li>
<li><a href="terms.php">Terms & Conditions</a></li>
</ul>

</div>

<!-- COLUMN 4 -->
<div class="footer-col">

<h4>Contact Info</h4>

<p>Email: info@machineco.com</p>
<p>Phone: +91 98765 43210</p>
<p>Address: Industrial Area, Mumbai, India</p>

</div>

</div>

<!-- COPYRIGHT BAR -->

<div class="footer-bottom">

© <?php echo date("Y"); ?> MachineCo. All rights reserved.

</div>

</footer>


<!-- FOOTER STYLING -->

<style>

.footer{

background:linear-gradient(135deg,#020617,#0f172a);
color:white;
padding:60px 50px 20px 50px;

}

.footer-container{

display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:40px;

}

.footer-col h4{

margin-bottom:20px;
color:#00c6ff;

}

.footer-logo{

font-size:28px;
margin-bottom:15px;

}

.footer-logo span{

color:#00c6ff;

}

.footer-text{

opacity:0.7;
line-height:1.6;
margin-bottom:20px;

}

.footer-col ul{

list-style:none;
padding:0;

}

.footer-col ul li{

margin-bottom:10px;

}

.footer-col ul li a{

text-decoration:none;
color:white;
opacity:0.8;
transition:0.3s;

}

.footer-col ul li a:hover{

color:#00c6ff;
opacity:1;

}

.social-icons a{

margin-right:15px;
font-size:20px;
color:white;
transition:0.3s;

}

.social-icons a:hover{

color:#00c6ff;
transform:scale(1.2);

}

.footer-bottom{

border-top:1px solid rgba(255,255,255,0.1);
margin-top:40px;
padding-top:15px;
text-align:center;
opacity:0.6;

}

/* Responsive */

@media(max-width:768px){

.footer{
padding:50px 25px 20px 25px;
}

}

</style>

<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">