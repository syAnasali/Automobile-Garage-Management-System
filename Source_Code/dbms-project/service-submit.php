<?php
session_start();

// Connect to database
$conn = new mysqli('localhost', 'root', '', 'dbms-project');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$data = [
    'make' => $_POST['make'],
    'model' => $_POST['model'],
    'manufacturing_year' => $_POST['manufacturing_year'],
    'registration_number' => $_POST['registration_number'],
    'licence_plate_number' => $_POST['licence_plate_number'],
    'kilometres' => $_POST['kilometres'],
    'service_required' => $_POST['service_required'],
    'description' => $_POST['description'],
    'service_buddy' => $_POST['service_buddy'],
    'intake_date' => $_POST['intake_date'],
    'delivery_date' => $_POST['delivery_date'],
    'customer_name' => $_POST['customer_name'],
    'phone_number' => $_POST['phone_number']
];

// Insert into DB
$stmt = $conn->prepare("INSERT INTO vehicle_services 
    (make, model, manufacturing_year, registration_number, licence_plate_number, kilometres, service_required, description, service_buddy, intake_date, delivery_date, customer_name, phone_number) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "ssississsssss",
    $data['make'],
    $data['model'],
    $data['manufacturing_year'],
    $data['registration_number'],
    $data['licence_plate_number'],
    $data['kilometres'],
    $data['service_required'],
    $data['description'],
    $data['service_buddy'],
    $data['intake_date'],
    $data['delivery_date'],
    $data['customer_name'],
    $data['phone_number']
);

if ($stmt->execute()) {
    $_SESSION['service_data'] = $data;
    header("Location: service-summary.php");
    exit();
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
