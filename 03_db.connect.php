<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gp_a03";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if ($conn) {
    // Sambungan berjaya - biarkan kosong
} else {
    echo "Connection failed: " . mysqli_connect_error();
    exit();
}
?>