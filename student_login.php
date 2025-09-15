<?php
session_start();
include "db.php"; // database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric   = mysqli_real_escape_string($conn, $_POST['matric']);
    $password = $_POST['password'];

    // Find student by matric only
    $query = "SELECT * FROM students WHERE matric='$matric' LIMIT 1";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $student = $result->fetch_assoc();
        $dbPassword = $student['password'];
        $isValid = false;

        // ✅ Case 1: Verify hashed password
        if (password_verify($password, $dbPassword)) {
            $isValid = true;
        }
        // ✅ Case 2: Check if DB still has plain text password
        elseif ($password === $dbPassword) {
            $isValid = true;

            // 🔒 Auto-upgrade to hashed password
            $newHashed = password_hash($password, PASSWORD_DEFAULT);
            $update = "UPDATE students SET password='$newHashed' WHERE id=".$student['id'];
            $conn->query($update);
        }

        if ($isValid) {
            // Save student info in session
            $_SESSION['student_id']   = $student['id'];
            $_SESSION['student_name'] = $student['fullname'];
            $_SESSION['faculty']      = $student['faculty'];
            $_SESSION['department']   = $student['department'];
            $_SESSION['level']        = $student['level'];

            // Insert into logs
            $login_time = date("Y-m-d H:i:s");
            $fullname   = $student['fullname'];
            $whatsapp   = $student['whatsapp'];

            $insertLog = "INSERT INTO student_logs (fullname, matric, whatsapp, login_time) 
                          VALUES ('$fullname', '$matric', '$whatsapp', '$login_time')";
            $conn->query($insertLog);

            echo "success";
        } else {
            echo "invalid"; // Wrong password
        }
    } else {
        echo "invalid"; // Matric not found
    }
}
?>
