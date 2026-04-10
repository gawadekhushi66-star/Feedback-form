<?php
include 'config.php';

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];
$rating = $_POST['rating'];

$conn->query("INSERT INTO feedback (name,email,message,rating)
VALUES ('$name','$email','$message','$rating')");
?>

<script>
alert("Feedback Submitted!");
window.location="index.html";
</script>