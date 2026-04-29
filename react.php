<?php
include 'db.php';

$id = $_GET['id'];
$type = $_GET['type'];

if($type == 'dead') {
    $conn->query("UPDATE graves SET dead = dead + 1 WHERE id=$id");
}
if($type == 'funny') {
    $conn->query("UPDATE graves SET funny = funny + 1 WHERE id=$id");
}
if($type == 'pain') {
    $conn->query("UPDATE graves SET pain = pain + 1 WHERE id=$id");
}
?>