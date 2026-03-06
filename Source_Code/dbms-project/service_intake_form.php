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
    <meta charset="UTF-8" />
    <title>Service Intake Form</title>
    <link rel="icon" href="favicon.ico" />
    <link rel="stylesheet" href="service_intake_form-style.css">
</head>
<body>
    <h2>Vehicle Service Intake Form</h2>
    <h3>Please Enter Required Details In The Form Given</h3>

    <div class="form-container">
        <form action="service-submit.php" method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Make</label>
                    <input type="text" name="make" placeholder="Make" required />
                </div>
                <div class="form-group">
                    <label>Model</label>
                    <input type="text" name="model" placeholder="Model" required />
                </div>
                <div class="form-group">
                    <label>Manufacturing Year</label>
                    <input type="number" name="manufacturing_year" placeholder="Year" required />
                </div>
                <div class="form-group">
                    <label>Registration Number</label>
                    <input type="text" name="registration_number" placeholder="Registration #" required />
                </div>
                <div class="form-group">
                    <label>License Plate Number</label>
                    <input type="text" name="licence_plate_number" placeholder="Plate #" required />
                </div>
                <div class="form-group">
                    <label>Kilometres Driven</label>
                    <input type="number" name="kilometres" placeholder="e.g. 45000" required />
                </div>
                <div class="form-group">
                    <label>Service Required</label>
                    <input type="text" name="service_required" placeholder="Oil Change, etc." required />
                </div>
                <div class="form-group">
                    <label>Assigned Service Buddy</label>
                    <input type="text" name="service_buddy" placeholder="Technician Name" required />
                </div>
                <div class="form-group">
                    <label>Intake Date</label>
                    <input type="date" name="intake_date" required />
                </div>
                <div class="form-group">
                    <label>Delivery Date</label>
                    <input type="date" name="delivery_date" required />
                </div>
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" name="customer_name" placeholder="Vehicle Owner's Name" required />
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone_number" placeholder="e.g. 9414780000" required />
                </div>
                <div class="form-group" style="flex: 1 1 100%;">
                    <label>Service Description</label>
                    <textarea name="description" placeholder="Describe the service needed..." required></textarea>
                </div>
            </div>
            <div style="text-align: center;">
    <button type="submit">Submit Service Request</button>
</div>

        </form>
    </div>
<div style="text-align: center; margin-top: 30px;">
    <a href="homepage.php" style="
        display: inline-block;
        padding: 12px 25px;
        background-color: #00bcd4;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
        font-size: 16px;
        transition: background 0.3s;">
        ⬅ Back to Homepage
    </a>
</div>
</body>
</html>