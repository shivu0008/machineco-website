<?php

include("../includes/db.php");

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM slider WHERE id='$id'");

header("Location: slider.php");

?>
