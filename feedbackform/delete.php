<?php
include 'config.php';

$id = $_GET['id'];

$conn->query("DELETE FROM feedback WHERE id=$id");

header("Location: feedbacks.php");
?>