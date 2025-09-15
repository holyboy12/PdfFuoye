<?php
// fetch_login_logs.php
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fuoyePdf";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}

// fetch logs joined with student details
$sql = "SELECT login_logs.id, students.fullname, students.matric, students.whatsapp, login_logs.login_time 
        FROM login_logs
        INNER JOIN students ON login_logs.student_id = students.id
        ORDER BY login_logs.login_time DESC";

$result = $conn->query($sql);

$logs = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
}

echo json_encode($logs);
$conn->close();
?>
