<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $registration_number = trim($_POST['registration_number']);

    // Connect to the database
    $conn = new mysqli("localhost", "root", "", "dbms-project");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and execute the query
    $stmt = $conn->prepare("SELECT * FROM vehicle_services WHERE registration_number = ?");
    $stmt->bind_param("s", $registration_number);
    $stmt->execute();
    $result = $stmt->get_result();

    // Separate records by status
    $pending_services = [];
    $completed_services = [];

    while ($row = $result->fetch_assoc()) {
        if ($row['status'] === 'pending') {
            $pending_services[] = $row;
        } else {
            $completed_services[] = $row;
        }
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: vehicle_lookup.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Records for <?php echo htmlspecialchars($registration_number); ?></title>
    <link rel="icon" href="favicon.ico" />
    <link rel="stylesheet" href="vehicle_lookup_results-style.css">
</head>
<body>
    <h2>Service Records for <?php echo htmlspecialchars($registration_number); ?></h2>

    <?php if (!empty($pending_services)): ?>
        <h3>🔧 Pending Services</h3>
        <table>
            <tr>
                <th>Make</th>
                <th>Model</th>
                <th>Customer</th>
                <th>Intake Date</th>
                <th>Delivery Date</th>
                <th>Service Buddy</th>
                <th>Service Description</th>
            </tr>
            <?php foreach ($pending_services as $service): ?>
                <tr>
                    <td><?php echo htmlspecialchars($service['make']); ?></td>
                    <td><?php echo htmlspecialchars($service['model']); ?></td>
                    <td><?php echo htmlspecialchars($service['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($service['intake_date']); ?></td>
                    <td><?php echo htmlspecialchars($service['delivery_date']); ?></td>
                    <td><?php echo htmlspecialchars($service['service_buddy']); ?></td>
                    <td><?php echo htmlspecialchars($service['description']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No pending services found for this vehicle.</p>
    <?php endif; ?>

    <?php if (!empty($completed_services)): ?>
        <h3>✅ Completed Services</h3>
        <table>
            <tr>
                <th>Make</th>
                <th>Model</th>
                <th>Customer</th>
                <th>Intake Date</th>
                <th>Delivery Date</th>
                <th>Service Buddy</th>
                <th>Service Description</th>
            </tr>
            <?php foreach ($completed_services as $service): ?>
                <tr>
                    <td><?php echo htmlspecialchars($service['make']); ?></td>
                    <td><?php echo htmlspecialchars($service['model']); ?></td>
                    <td><?php echo htmlspecialchars($service['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($service['intake_date']); ?></td>
                    <td><?php echo htmlspecialchars($service['delivery_date']); ?></td>
                    <td><?php echo htmlspecialchars($service['service_buddy']); ?></td>
                    <td><?php echo htmlspecialchars($service['description']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No completed services found for this vehicle.</p>
    <?php endif; ?>

    <div>
        <a href="vehicle_lookup.php" class="btn-back">🔙 Search Another Vehicle</a>
    </div>
    <div>
        <a href="homepage.php" class="btn-back">⬅ Back to Homepage</a>
    </div>
</body>
</html>
