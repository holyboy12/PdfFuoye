<?php
// Database connection
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "fuoyePdf";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure uploads folder exists
$uploadDir = __DIR__ . "/uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title      = $conn->real_escape_string($_POST['title']);
    $department = $conn->real_escape_string($_POST['department']);
    $level      = $conn->real_escape_string($_POST['level']);
    $uploadedBy = "admin";

    // Check if file is uploaded
    if (isset($_FILES["pdf"]) && $_FILES["pdf"]["error"] === UPLOAD_ERR_OK) {
        $fileTmp  = $_FILES["pdf"]["tmp_name"];
        $fileName = time() . "_" . basename($_FILES["pdf"]["name"]);
        $filePath = "uploads/" . $fileName; // relative path for DB
        $destPath = $uploadDir . $fileName; // absolute path for saving

        // Only allow PDFs
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if ($fileType !== "pdf") {
            die("Error: Only PDF files are allowed.");
        }

        // Move uploaded file
        if (move_uploaded_file($fileTmp, $destPath)) {
            // Insert into DB
            $sql = "INSERT INTO pdfs (title, department, level, file_path, uploaded_by, status, uploaded_at) 
                    VALUES ('$title', '$department', '$level', '$filePath', '$uploadedBy', 'approved', NOW())";

            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('✅ PDF uploaded successfully!'); window.location.href='admin_dashboard.html';</script>";
            } else {
                echo "Database Error: " . $conn->error;
            }
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "No file uploaded or upload error.";
    }
}

$conn->close();
?>
