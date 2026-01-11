<?php
session_start();
include '../php/db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_id = $_POST['car_id'];

    // Delete car from the database
    $stmt = $conn->prepare("DELETE FROM cars WHERE car_id = ?");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $car_id);

    if ($stmt->execute()) {
        echo "Car deleted successfully.";
    } else {
        echo "Error deleting car: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: admin_vehicle.php");
    exit();
}
?>