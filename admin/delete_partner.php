<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT logo FROM partners WHERE id=$id");
$row = mysqli_fetch_assoc($result);

unlink("../uploads/".$row['logo']);

mysqli_query($conn,"DELETE FROM partners WHERE id=$id");

header("Location: partners.php");
?>