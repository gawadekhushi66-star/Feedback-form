<?php
include 'config.php';

$result = $conn->query("SELECT * FROM feedback");
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback Data</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #ff9a9e, #fad0c4);
}

/* Table */
table {
    width: 80%;
    margin: 40px auto;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}

th {
    background: #ff758c;
    color: white;
}
</style>

</head>
<body>

<h2 style="text-align:center;">User Feedback</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Feedback</th>
    <th>Rating</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['feedback']}</td>
        <td>{$row['rating']}</td>
    </tr>";
}
?>

</table>

</body>
</html>