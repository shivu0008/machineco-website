<?php

include("../includes/db.php");

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn,
"UPDATE gallery SET show_in_slider='$status' WHERE id='$id'");

header("Location: gallery.php");

?>