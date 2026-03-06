<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get form data
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// Connect to MySQL
$conn = new mysqli('localhost', 'root', '', 'dbms-project');

// Check connection
if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
} else {
    // Prepare SQL query
    $stmt = $conn->prepare("INSERT INTO registration (username, email, password) VALUES (?, ?, ?)");

    if ($stmt) {
        // Bind parameters and insert values into the database
        $stmt->bind_param("sss", $username, $email, $password);
        $stmt->execute();
        echo "Registration successful!";
        $stmt->close();
    } else {
        echo "Statement preparation failed: " . $conn->error;
    }

    $conn->close();
}
?>
