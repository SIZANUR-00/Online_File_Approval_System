<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$pass = "root"; // MAMP default password
$db = "file_approval_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

session_start();

$id_number = $_POST['id_number'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT password, name, role FROM users WHERE id_number=?");
$stmt->bind_param("s", $id_number);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($hashed_password, $name, $role);
    $stmt->fetch();
    if (password_verify($password, $hashed_password)) {
        $_SESSION['id_number'] = $id_number;
        $_SESSION['name'] = $name;
        $_SESSION['role'] = $role;
        if ($role === 'employee') {
            header("Location: ../employee/employee_dashboard.html");
        } elseif ($role === 'officer') {
            header("Location: ../officer_dashboard.html");
        } elseif ($role === 'admin') {
            header("Location: ../admin/admin_dashboard.html");
        } else {
            header("Location: ../dashboard.html");
        }
        exit();
    } else {
        echo "<script>alert('Invalid password!');window.location.href='../login.html';</script>";
    }
} else {
    echo "<script>alert('ID Number not found!');window.location.href='../login.html';</script>";
}
$stmt->close();
$conn->close();
?>