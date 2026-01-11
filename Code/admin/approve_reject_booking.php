<?php
session_start();
include '../php/db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $status = 'approved';
    } elseif ($action === 'reject') {
        $status = 'rejected';
    } else {
        echo "Invalid action.";
        exit();
    }

    // Update booking status in the database
    $stmt = $conn->prepare("UPDATE booking_requests SET status = ? WHERE booking_id = ?");
    $stmt->bind_param("si", $status, $booking_id);

    if ($stmt->execute()) {
        if ($status === 'rejected') {
            echo "Booking rejected.";
        } else {
            echo "Booking approved.";
        }
    } else {
        echo "Error updating booking status: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: bookings.php");
    exit();
}
?>