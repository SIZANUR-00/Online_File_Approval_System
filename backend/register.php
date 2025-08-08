<?php
$host = "localhost";
$user = "root";
$pass = "root"; // MAMP default password
$db = "file_approval_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("<script>alert('Database connection failed!');window.location.href='../register.html';</script>");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$required = ['id_number', 'name', 'email', 'phone', 'password', 'dept'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        echo "<script>alert('All fields are required!');window.location.href='../register.html';</script>";
        exit();
    }
}

$id_number = $_POST['id_number'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$dept = $_POST['dept'];

$check = $conn->prepare("SELECT id_number FROM users WHERE id_number=?");
$check->bind_param("s", $id_number);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    echo "<script>alert('ID Number already registered!');window.location.href='../register.html';</script>";
    $check->close();
    $conn->close();
    exit();
}
$check->close();

$stmt = $conn->prepare("INSERT INTO users (id_number, name, email, phone, password, dept) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $id_number, $name, $email, $phone, $password, $dept);

if ($stmt->execute()) {
    echo "<script>alert('Registration successful!');window.location.href='../login.html';</script>";
} else {
    echo "<script>alert('Registration failed!');window.location.href='../register.html';</script>";
}
$stmt->close();
$conn->close();
?>