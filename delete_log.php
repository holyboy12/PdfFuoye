<?php
// delete_log.php

// DB connection
$servername = "localhost";
$username = "root"; // default for XAMPP
$password = "";     // default for XAMPP
$dbname = "student_portal"; // change if your DB name is different

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}

// Check if log_id is passed
if (isset($_POST['log_id'])) {
    $log_id = intval($_POST['log_id']);

    $sql = "DELETE FROM student_logs WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $log_id);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Log deleted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete log."]);
    }

    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "No log_id provided."]);
}

$conn->close();
?>
