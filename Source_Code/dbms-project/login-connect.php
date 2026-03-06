<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Get form data
$username = $_POST['username'];
$password = $_POST['password'];

// Connect to MySQL
$conn = new mysqli('localhost', 'root', '', 'dbms-project');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare SQL query to fetch user password
$stmt = $conn->prepare("SELECT password FROM registration WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo "❌ No such user exists.";
} else {
    $stmt->bind_result($stored_password);
    $stmt->fetch();

    //Password comparison
    if ($password === $stored_password) {
        // Password matches
        $_SESSION['username'] = $username;
        header("Location: homepage.php"); // Redirect to homepage
        exit();
    } else {
        echo "❌ Incorrect password.";
    }
}

$stmt->close();
$conn->close();
?>
