<?php
session_start();
include './php/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'] ?? null;

    if (!$booking_id) {
        die("Booking ID is required.");
    }

    // Update the booking status to 'completed'
    $query = "UPDATE booking_requests SET status = 'completed' WHERE booking_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header("Location: user_cars.php?message=Booking marked as completed.");
    } else {
        die("Failed to update booking status.");
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: user_cars.php");
    exit;
}
?>