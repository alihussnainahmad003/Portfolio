<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$dob = $_POST['dob'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'];

if ($password !== $cpassword) {
    echo "Passwords do not match";
    exit();
}

$sql = "INSERT INTO users (name, email, dob, password, cpassword)
        VALUES ('$name', '$email', '$dob', '$password', '$cpassword')";

if (mysqli_query($conn, $sql)) {
    header("Location: login.html");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

