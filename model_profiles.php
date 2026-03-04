<?php
$sql = "SELECT * FROM profiles";
// ToDo: Run the SQL query on the database
$result = $conn->query($sql);

$row = $result->fetch();

print_r($row);
?>