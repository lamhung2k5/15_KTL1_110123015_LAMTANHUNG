<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gianhanghandmade";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Kết nối thất bại: " . mysqli_connect_error());
}
?>