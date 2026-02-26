<?php
$conn = new mysqli("localhost", "root", "", "");

if ($conn->connect_error) {
    die("Failed: " . $conn->connect_error);
} else {
    echo "Connected successfully!";
}
?>