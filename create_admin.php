<?php

$conn = mysqli_connect("localhost", "root", "root123", "machinery_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$username = "admin";

/* CHANGE PASSWORD HERE */
$newPassword = "Machine@123";

/* hash password */
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

/* UPDATE existing admin password */
$sql = "UPDATE admin_users 
        SET password='$hashedPassword'
        WHERE username='$username'";

if(mysqli_query($conn, $sql)){
    echo "Password updated successfully";
}else{
    echo "Error: " . mysqli_error($conn);
}

?>
