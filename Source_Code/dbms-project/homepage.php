<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Homepage</title>
    <link rel="icon" href="favicon.ico" />
    <link rel="stylesheet" href="homepage-style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="page-container">
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">Automobile Service Portal</div>
            <ul class="nav-links">
                <li><a href="homepage.php">Home</a></li>
                <li><a href="service_intake_form.php">Service Intake</a></li>
                <li><a href="database.php">Database</a></li>
                <li><a href="services_remaining.php">Pending Services</a></li>
                <li><a href="services_completed.php">Completed Services</a></li>
                <li><a href="vehicle_lookup.php">Search Vehicle</a></li>
                <li>
                    <form action="logout.php" method="POST" class="logout-form">
                        <button type="submit">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <h2>Welcome, <?php echo $username; ?>!</h2>
        <h3>This is the Homepage of Our Automobile Garage Management System</h3>
        <p>
            Explore the various functionalities of our Vehicle Service Portal. Navigate through the menu to manage service records, view pending and completed services, and search for specific vehicle information.
        </p>


        <div class="feature-grid">
  <div class="feature-box left">
    <h3>📝 Service Intake Form</h3>
    <p>Fill in all necessary information of a vehicle in the workshop for service and repairs, then view a summary of the form filled.</p>
  </div>
  <div class="feature-box right">
    <h3>📊 View Database</h3>
    <p>Access all stored data, including vehicles pending repairs and those already serviced.</p>
  </div>
  <div class="feature-box left">
    <h3>🔍 Vehicle Lookup</h3>
    <p>Examine past and current repairs of vehicles based on their registration number.</p>
  </div>
  <div class="feature-box right">
    <h3>🔐 Secure Access</h3>
    <p>Ensure data safety and privacy via a login wall that blocks unauthorized access, redirecting users to the login page until successful authentication.</p>
  </div>
</div>


    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>
                A well Designed And Developed Automobile Garage Management System
            </p>
        </div>
    </footer>
    </div>
</body>
</html>
