<?php
$conn = new mysqli("localhost", "root", "", "graveyard");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>