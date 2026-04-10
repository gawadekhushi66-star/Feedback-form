<?php
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM feedback WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Feedback</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #ff9a9e, #fad0c4);
}

.form-box {
    width: 400px;
    margin: 50px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

input, textarea {
    width: 100%;
    margin: 10px 0;
    padding: 8px;
}

button {
    background: #ff5e78;
    color: white;
    padding: 10px;
    border: none;
}
</style>

</head>

<body>

<div class="form-box">
<h2>Edit Feedback</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Name</label>
<input type="text" name="name" value="<?php echo $row['name']; ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?php echo $row['email']; ?>" required>

<label>Feedback</label>
<textarea name="message" required><?php echo $row['message']; ?></textarea>

<label>Rating (1-5)</label>
<input type="number" name="rating" value="<?php echo $row['rating']; ?>" min="1" max="5">

<button type="submit">Update</button>

</form>
</div>

</body>
</html>