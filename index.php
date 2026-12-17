<?php
$connm = new mysqli("localhost", "Hermano",
"ABC123_" "store");

$username = $_post["username"];
$password = $_post["password"];

$sql = "INSERT INTO users (username, password)
VALUES (´$username´, ´password´)";

$conn->query($sql);



?>

<form action="index.php" method="POST">
    <input type="text" name="username" placeholder="username">
    <input type="password" name="password" placeholder="password">
    <button type="submit">REGRISTER</button>
</form>