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

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['service_id'])) {
    $service_id = intval($_POST['service_id']);
    $stmt = $conn->prepare("UPDATE vehicle_services SET status = 'completed' WHERE id = ?");
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $stmt->close();
    // Redirect to avoid form resubmission
    header("Location: services_remaining.php");
    exit();
}

// Fetch pending services
$result = $conn->query("SELECT * FROM vehicle_services WHERE status = 'pending' ORDER BY intake_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services Remaining</title>
    <link rel="icon" href="favicon.ico" />
    <link rel="stylesheet" href="services-remaining-style.css">
</head>
<body>
    <h2>🛠️ Services Remaining</h2>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <?php while ($fieldinfo = $result->fetch_field()): ?>
                    <th><?php echo ucwords(str_replace('_', ' ', $fieldinfo->name)); ?></th>
                <?php endwhile; ?>
                <th>Action</th>
            </tr>
            <?php
            $result->data_seek(0);
            while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?php echo htmlspecialchars($value); ?></td>
                    <?php endforeach; ?>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="service_id" value="<?php echo $row['id']; ?>">
                            <button type="submit">Mark as Completed</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#ccc;">No pending service records found.</p>
    <?php endif; ?>
    <div style="text-align:center; margin-top:20px;">
        <a href="services_completed.php" class="btn-back">✅ View Completed Services</a>
        <a href="homepage.php" class="btn-back">⬅ Back to Homepage</a>
    </div>
</body>
</html>

<?php $conn->close(); ?>
