<?php
header("Content-Type: application/json");
error_reporting(0); // hide warnings/notices
ini_set('display_errors', 0);

// DB connection
$conn = new mysqli("localhost", "root", "", "fuoyePdf");
if ($conn->connect_error) {
    echo json_encode(["error" => "Database connection failed"]);
    exit();
}

// Query only pending uploads
$sql = "SELECT id, title, department, level, file_path, uploaded_by, status, uploaded_at 
        FROM pdfs WHERE status='pending' ORDER BY uploaded_at DESC";

$result = $conn->query($sql);

$uploads = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $uploads[] = [
            "id"          => $row["id"],
            "title"       => $row["title"],
            "department"  => $row["department"],
            "level"       => $row["level"],
            "file_path"   => $row["file_path"],
            "uploaded_by" => $row["uploaded_by"],
            "status"      => $row["status"],
            "uploaded_at" => $row["uploaded_at"]
        ];
    }
}

// Always return valid JSON
echo json_encode($uploads, JSON_UNESCAPED_SLASHES);
$conn->close();
?>
