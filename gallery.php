<?php include("includes/header.php"); ?>
<?php include("includes/db.php"); ?>

<style>

/* PAGE SECTION */

.gallery-section{
padding:80px 40px;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
min-height:100vh;
}


/* TITLE */

.gallery-title{
text-align:center;
font-size:38px;
margin-bottom:50px;
color:white;
}


/* GRID */

.gallery-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
gap:35px;
}


/* CARD */

.gallery-card{
background:rgba(255,255,255,0.05);
border-radius:18px;
overflow:hidden;
box-shadow:0 0 20px rgba(0,198,255,0.15);
transition:0.35s;
cursor:pointer;
}

.gallery-card:hover{
transform:translateY(-10px);
box-shadow:0 0 40px rgba(0,198,255,0.4);
}


/* MEDIA */

.gallery-media{
width:100%;
height:260px;
background:linear-gradient(135deg,#020617,#0f172a);
display:flex;
align-items:center;
justify-content:center;
padding:15px;
}

.gallery-media img,
.gallery-media video{
max-width:100%;
max-height:100%;
object-fit:contain;
border-radius:12px;
box-shadow:0 0 15px rgba(0,0,0,0.6);
}


/* CAPTION */

.gallery-caption{
padding:16px;
color:white;
font-size:18px;
text-align:center;
background:rgba(0,0,0,0.35);
}


/* MODAL */

.gallery-modal{
display:none;
position:fixed;
z-index:99999;
left:0;
top:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.95);
justify-content:center;
align-items:center;
}


/* MODAL MEDIA */

.gallery-modal-content img,
.gallery-modal-content video{
max-width:90%;
max-height:90vh;
border-radius:12px;
box-shadow:0 0 40px rgba(0,198,255,0.5);
}


/* CLOSE */

.gallery-close{
position:absolute;
top:20px;
right:40px;
font-size:40px;
color:white;
cursor:pointer;
}


/* NAV */

.gallery-nav{
position:absolute;
top:50%;
transform:translateY(-50%);
font-size:50px;
color:white;
cursor:pointer;
padding:15px;
background:rgba(0,0,0,0.4);
border-radius:50%;
}

.gallery-prev{ left:30px; }
.gallery-next{ right:30px; }

.gallery-nav:hover{
background:#00c6ff;
}

</style>



<div class="gallery-section">

<h2 class="gallery-title">Gallery</h2>

<div class="gallery-grid">

<?php

$result = mysqli_query($conn,"SELECT * FROM gallery ORDER BY id DESC");

$index=0;

while($row = mysqli_fetch_assoc($result)){

$file="uploads/".$row['file_name'];
$type=$row['type'];

?>

<div class="gallery-card">

<div class="gallery-media">

<?php if($type=="video"){ ?>

<video onclick="openGallery(<?php echo $index;?>)">
<source src="<?php echo $file;?>">
</video>

<?php } else { ?>

<img src="<?php echo $file;?>"
onclick="openGallery(<?php echo $index;?>)">

<?php } ?>

</div>

<div class="gallery-caption">

<?php echo htmlspecialchars($row['title']); ?>

</div>

</div>


<script>

if(!window.galleryItems) galleryItems=[];

galleryItems.push({
src:"<?php echo $file;?>",
type:"<?php echo $type;?>"
});

</script>

<?php

$index++;

}

?>

</div>

</div>



<!-- MODAL -->

<div id="galleryModal" class="gallery-modal">

<span class="gallery-close" onclick="closeGallery()">×</span>

<span class="gallery-nav gallery-prev" onclick="prevMedia()">❮</span>

<span class="gallery-nav gallery-next" onclick="nextMedia()">❯</span>

<div class="gallery-modal-content" id="galleryModalContent"></div>

</div>



<script>

let currentIndex=0;
let slideshowInterval;


/* OPEN */

function openGallery(index){

currentIndex=index;

showMedia();

document.getElementById("galleryModal").style.display="flex";

startSlideshow();

}


/* SHOW MEDIA */

function showMedia(){

let item=galleryItems[currentIndex];

let content=document.getElementById("galleryModalContent");

if(item.type=="video"){

content.innerHTML=
`<video src="${item.src}" controls autoplay onplay="stopSlideshow()" onpause="startSlideshow()"></video>`;

}else{

content.innerHTML=`<img src="${item.src}">`;

}

}


/* NEXT */

function nextMedia(){

currentIndex++;

if(currentIndex>=galleryItems.length)
currentIndex=0;

showMedia();

}


/* PREVIOUS */

function prevMedia(){

currentIndex--;

if(currentIndex<0)
currentIndex=galleryItems.length-1;

showMedia();

}


/* CLOSE */

function closeGallery(){

document.getElementById("galleryModal").style.display="none";

stopSlideshow();

}


/* AUTO SLIDESHOW */

function startSlideshow(){

stopSlideshow();

slideshowInterval=setInterval(nextMedia,4000);

}


function stopSlideshow(){

clearInterval(slideshowInterval);

}


/* CLICK OUTSIDE CLOSE */

document.getElementById("galleryModal").onclick=function(e){

if(e.target.id=="galleryModal"){

closeGallery();

}

};

</script>



<?php include("includes/footer.php"); ?>