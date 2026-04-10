<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>User Feedbacks</title>

<style>

/* Background same as home */
body {
    font-family: Arial;
    margin: 0;
    background: linear-gradient(135deg, #ff9a9e, #fad0c4);
}

/* NAVBAR */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 10px 30px;
}

.nav-left {
    display: flex;
    align-items: center;
}

.nav-left img {
    width: 60px;
    border-radius: 50%;
}

.logo-text {
    font-size: 22px;
    color: #ff5e78;
    font-weight: bold;
    margin-left: 10px;
}

.nav-right a {
    margin-left: 20px;
    text-decoration: none;
    color: black;
}

/* FEEDBACK CARDS */
.container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    padding: 30px;
}

.card {
    background: white;
    width: 260px;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
}

.card h3 {
    color: #ff5e78;
}

.card p {
    font-size: 14px;
}

/* Rating stars */
.stars {
    color: gold;
    font-size: 18px;
}

.edit-btn {
    background: #4CAF50;
    color: white;
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 5px;
    margin-right: 5px;
}

.delete-btn {
    background: #ff4d4d;
    color: white;
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 5px;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
  <div class="nav-left">
        <img src="Pink beauty essentials with delicate blossoms.png" alt="logo">
        <div class="logo-text">PureBeauty</div>
    </div>

    <div class="nav-right">
        <a href="index.html">Home</a>
    </div>
</div>

<h2 style="text-align:center;">💬 Customer Feedbacks</h2>

<div class="container">

<?php
$result = $conn->query("SELECT * FROM feedback ORDER BY id DESC");

while($row = $result->fetch_assoc()) {
    echo "
    <div class='card'>
        <h3>{$row['name']}</h3>
        <p><b>Email:</b> {$row['email']}</p>
        <p>{$row['message']}</p>
        <div class='stars'>" . str_repeat("★", $row['rating']) . "</div>

        <br>

        <a href='edit.php?id={$row['id']}' class='edit-btn'>Edit</a>
        <a href='delete.php?id={$row['id']}' class='delete-btn'
           onclick=\"return confirm('Are you sure?')\">Delete</a>
    </div>
    ";
}
?>
</div>

</body>
</html>