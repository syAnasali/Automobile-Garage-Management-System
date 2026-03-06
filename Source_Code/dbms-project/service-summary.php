<?php
session_start();

if (!isset($_SESSION['service_data'])) {
    echo "No service data found.";
    exit();
}

$data = $_SESSION['service_data'];
unset($_SESSION['service_data']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Summary</title>
    <link rel="icon" href="favicon.ico" />
    <link rel="stylesheet" href="service-summary-style.css">
</head>
<body>
    <h2>✅ Service Request Submitted</h2>
    <p>Here are the details you provided:</p>

    <div class="decor-bar"></div>

    <table>
        <?php foreach ($data as $key => $value): ?>
            <tr>
                <th><?php echo ucwords(str_replace('_', ' ', $key)); ?></th>
                <td><?php echo htmlspecialchars($value); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <a href="homepage.php">⬅ Back to Homepage</a>
</body>
</html>
