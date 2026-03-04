<?php
print($_SESSION['username']);
$sql = "SELECT * FROM profiles WHERE username = ?;";
$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION['username']]);
$row = $stmt->fetch();
print_r($row);
?>