<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$first = $_POST['first_name'];
$middle = $_POST['middle_name'];
$last = $_POST['last_name'];
$email = $_POST['email'];
$password_input = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password_input !== $confirm_password) {
    die("Passwords do not match. <a href='index.html'>Go back</a>");
}

$pass_hash = password_hash($password_input, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (first_name, middle_name, last_name, email, password_hash)
        VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $first, $middle, $last, $email, $pass_hash);

if ($stmt->execute()) {
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['first_name'] = $first;
    $_SESSION['email'] = $email;
    header("Location: dashboard.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
