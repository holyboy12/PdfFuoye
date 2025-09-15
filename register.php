<?php
// Database connection
$servername = "localhost";
$username   = "root";   // change if different
$password   = "";       // change if you set a MySQL password
$dbname     = "fuoyePdf";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$fullname   = mysqli_real_escape_string($conn, $_POST['fullname']);
$email      = mysqli_real_escape_string($conn, $_POST['email']);
$faculty    = mysqli_real_escape_string($conn, $_POST['faculty']);
$department = mysqli_real_escape_string($conn, $_POST['department']);
$level      = mysqli_real_escape_string($conn, $_POST['level']);
$matric     = mysqli_real_escape_string($conn, $_POST['matric']);   // Added matric
$whatsapp   = mysqli_real_escape_string($conn, $_POST['whatsapp']);
$password   = mysqli_real_escape_string($conn, $_POST['password']);

// Hash password before saving
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// ✅ Correct table name (students)
$sql = "INSERT INTO students (fullname, email, faculty, department, level, matric, whatsapp, password) 
        VALUES ('$fullname', '$email', '$faculty', '$department', '$level', '$matric', '$whatsapp', '$hashedPassword')";

if ($conn->query($sql) === TRUE) {
  echo "<script>
          alert('✅ Registration successful! You can now login.');
          window.location.href = 'student_login.html';
        </script>";
} else {
  echo "❌ Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
