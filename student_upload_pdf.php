<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $department = $_POST["department"];
    $level = $_POST["level"];

    // File upload
    if (isset($_FILES["pdfFile"]) && $_FILES["pdfFile"]["error"] == 0) {
        $fileName = $_FILES["pdfFile"]["name"];
        $fileTmp = $_FILES["pdfFile"]["tmp_name"];
        $targetDir = "uploads/";
        $targetFile = $targetDir . time() . "_" . basename($fileName);

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (move_uploaded_file($fileTmp, $targetFile)) {
            $stmt = $conn->prepare("INSERT INTO pdfs (title, department, level, file_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $title, $department, $level, $targetFile);
            if ($stmt->execute()) {
                echo "success";
            } else {
                echo "Database error";
            }
            $stmt->close();
        } else {
            echo "File upload failed";
        }
    } else {
        echo "No file selected";
    }
}
$conn->close();
?>
