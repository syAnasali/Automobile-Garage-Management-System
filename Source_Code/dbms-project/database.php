<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

// Connect to database
$conn = new mysqli("localhost", "root", "", "dbms-project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all service records
$sql = "SELECT * FROM vehicle_services ORDER BY intake_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Database</title>
    <link rel="icon" href="favicon.ico" />
    <link rel="stylesheet" href="database-style.css">
</head>
<body>
    <h2>📋 All Vehicle Service Records</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <?php while ($fieldinfo = $result->fetch_field()): ?>
                    <th><?php echo ucwords(str_replace('_', ' ', $fieldinfo->name)); ?></th>
                <?php endwhile; ?>
            </tr>

            <?php
            // Reset pointer and fetch data rows
            $result->data_seek(0);
            while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?php echo htmlspecialchars($value); ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#ccc;">No service records found.</p>
    <?php endif; ?>

    <a href="homepage.php" class="btn-back">⬅ Back to Homepage</a>
</body>
</html>

<?php $conn->close(); ?>
