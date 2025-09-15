<?php
// fetch_login_summary.php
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

$sql = "SELECT DATE(login_time) AS date, COUNT(*) AS logins 
        FROM login_logs
        GROUP BY DATE(login_time)
        ORDER BY date DESC";

$result = $conn->query($sql);

$summary = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $summary[] = $row;
    }
}

echo json_encode($summary);
$conn->close();
?>
