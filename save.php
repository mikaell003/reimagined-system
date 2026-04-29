<?php
include 'db.php';

$title = $_POST['title'];
$birth = $_POST['birth_year'];
$death = $_POST['death_year'];
$cause = $_POST['cause'];
$message = $_POST['message'];

$sql = "INSERT INTO graves (title, birth_year, death_year, cause, message)
VALUES ('$title','$birth','$death','$cause','$message')";

$conn->query($sql);

$id = $conn->insert_id;

header("Location: view.php?id=$id");
?>