<?php
// filepath: /Users/mac/Project/Online_File_Approval_System/backend/submit_file.php
$host = "localhost";
$user = "root";
$pass = ""; // your DB password
$db = "file_approval_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

session_start();
$id_number = $_SESSION['id_number'] ?? '';
$file_name = $_FILES['file']['name'];
$tmp_name = $_FILES['file']['tmp_name'];
$target_dir = "../uploads/";
$target_file = $target_dir . basename($file_name);
$status = "Pending";
$date = date("Y-m-d");

if (move_uploaded_file($tmp_name, $target_file)) {
    $stmt = $conn->prepare("INSERT INTO applications (id_number, file_name, date_submitted, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $id_number, $file_name, $date, $status);
    if ($stmt->execute()) {
        echo "<script>alert('File submitted successfully!');window.location.href='../employee/my_applications.html';</script>";
    } else {
        echo "<script>alert('Database error!');window.location.href='../employee/apply.html';</script>";
    }
    $stmt->close();
} else {
    echo "<script>alert('File upload failed!');window.location.href='../employee/apply.html';</script>";
}
$conn->close();
?>