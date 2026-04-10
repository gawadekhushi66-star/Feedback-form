<?php
include 'config.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];
$rating = $_POST['rating'];

$conn->query("UPDATE feedback SET 
name='$name',
email='$email',
message='$message',
rating='$rating'
WHERE id=$id");

header("Location: feedbacks.php");
?>