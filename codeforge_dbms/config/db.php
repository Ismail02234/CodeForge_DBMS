<?php
$host = "127.0.0.1:3307";
$username = "root"; // Default XAMPP username
$password = "";     // Default XAMPP password is empty
$dbname = "project"; // Ensure this matches your database name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>