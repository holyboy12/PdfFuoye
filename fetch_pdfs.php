<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "fuoyePdf");

if ($conn->connect_error) {
    echo json_encode([]);
    exit();
}

$faculty    = $conn->real_escape_string($_POST['faculty']);
$department = $conn->real_escape_string($_POST['department']);
$level      = $conn->real_escape_string($_POST['level']);

$sql = "SELECT id, title, file_path 
        FROM pdfs 
        WHERE department='$department' 
          AND level='$level' 
          AND status='approved'   -- 👈 only approved files
        ORDER BY uploaded_at DESC";

$result = $conn->query($sql);

$pdfs = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdfs[] = [
            "id"        => $row["id"],
            "title"     => $row["title"],
            "file_path" => "../" . $row["file_path"] // adjust path so it works
        ];
    }
}

echo json_encode($pdfs, JSON_UNESCAPED_SLASHES);
$conn->close();
?>
