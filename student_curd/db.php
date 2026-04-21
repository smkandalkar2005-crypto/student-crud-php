<?php
$conn = mysqli_connect("localhost", "root", "Soham@12", "studentdb");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>