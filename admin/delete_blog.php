<?php

session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

include("../includes/db.php");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM blogs WHERE id=$id");

echo "<script>
alert('Blog Deleted Successfully');
window.location='blogs.php';
</script>";

?>