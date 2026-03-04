<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start the session
session_start();

// An easy way of sanitizing user input, run all user submitted data through this one to prevent XSS
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Database configuration
$servername = "localhost";
$dbname = "kostinse";
$username = "kostinse";
include "secrets.php";

// secrets.php looks something like this:
//connect to the db

$conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

print("Connected to the database successfully.");

// <?php $password = "sup3rs3cr3t";


?>