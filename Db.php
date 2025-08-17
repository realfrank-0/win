<?php
$conn = mysqli_connect("localhost", "root", "", "win");
if (!$conn) {
    echo "Database connection failed: " . mysqli_connect_error();
    exit;
}
?>