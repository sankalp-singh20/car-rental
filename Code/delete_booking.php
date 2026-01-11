<?php
session_start();
include './php/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];

    // Delete booking from the database
    $stmt = $conn->prepare("DELETE FROM booking_requests WHERE booking_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $booking_id, $user_id);

    if ($stmt->execute()) {
        echo "Booking deleted successfully.";
        header("Location: my_bookings.php");
        exit();
    } else {
        echo "Error deleting booking: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Booking ID is required.";
    exit();
}
?>