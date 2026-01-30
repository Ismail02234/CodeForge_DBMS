<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $conn->real_escape_string($_POST['id']);
    $username = $conn->real_escape_string($_POST['username']);
    $university = $conn->real_escape_string($_POST['university']);
    $role = $conn->real_escape_string($_POST['role']); // Capture role

    $sql = "INSERT INTO Users (id, username, university, rating, solvedCount, rank, role) 
            VALUES ('$id', '$username', '$university', 0, 0, 'Newbie', '$role')";

    if ($conn->query($sql)) {
        header("Location: ../database.php?msg=user_added");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>