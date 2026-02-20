<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");


$id = $_GET['id'];


/* DELETE IMAGE */

$result = mysqli_query($conn,
"SELECT photo FROM leadership WHERE id=$id");

$row = mysqli_fetch_assoc($result);

unlink("../uploads/".$row['photo']);


/* DELETE RECORD */

mysqli_query($conn,
"DELETE FROM leadership WHERE id=$id");


header("Location: leadership.php");

?>