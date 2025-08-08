<?php
// filepath: /Users/mac/Project/Online_File_Approval_System/backend/track.php
$host = "localhost";
$user = "root";
$pass = ""; // your DB password
$db = "file_approval_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

session_start();
$id_number = $_SESSION['id_number'] ?? '';

echo "<h2>Tracking Result</h2>";
if ($id_number) {
    $stmt = $conn->prepare("SELECT file_name, date_submitted, status FROM applications WHERE id_number=? ORDER BY date_submitted DESC");
    $stmt->bind_param("s", $id_number);
    $stmt->execute();
    $stmt->bind_result($file_name, $date, $status);

    echo "<table border='1' cellpadding='8'><tr><th>File Name</th><th>Date Submitted</th><th>Status</th></tr>";
    while ($stmt->fetch()) {
        echo "<tr>
                <td>$file_name</td>
                <td>$date</td>
                <td>$status</td>
              </tr>";
    }
    echo "</table>";
    $stmt->close();
} else {
    echo "Please log in to view your tracking information.";
}
$conn->close();
?>