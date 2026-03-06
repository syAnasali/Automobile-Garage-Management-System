<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Service Lookup</title>
    <link rel="icon" href="favicon.ico" />
    <link rel="stylesheet" href="vehicle_lookup-style.css">
</head>
<body>
    <h2>🔍 Vehicle Service Lookup</h2>
    <form action="vehicle_lookup_results.php" method="POST">
        <label for="registration_number">Enter Registration Number:</label>
        <input type="text" id="registration_number" name="registration_number" required>
        <button type="submit">Search</button>
    </form>
    
  <a href="homepage.php" class="btn-back">⬅ Back to Homepage</a>

</body>
</html>
