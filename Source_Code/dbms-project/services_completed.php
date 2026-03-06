<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
$conn = new mysqli("localhost", "root", "", "dbms-project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch completed services
$result = $conn->query("SELECT * FROM vehicle_services WHERE status = 'completed' ORDER BY delivery_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Completed Services</title>
    <link rel="icon" href="favicon.ico" />
    <link rel="stylesheet" href="services-completed-style.css">
</head>
<body>
    <h2>✅ Completed Services</h2>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <?php while ($fieldinfo = $result->fetch_field()): ?>
                    <th><?php echo ucwords(str_replace('_', ' ', $fieldinfo->name)); ?></th>
                <?php endwhile; ?>
            </tr>
            <?php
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
        <p style="text-align:center; color:#ccc;">No completed service records found.</p>
    <?php endif; ?>
    <div style="text-align:center; margin-top:20px;">
        <a href="services_remaining.php" class="btn-back">🛠️ View Pending Services</a>
        <a href="homepage.php" class="btn-back">⬅ Back to Homepage</a>
    </div>
</body>
</html>

<?php $conn->close(); ?>
