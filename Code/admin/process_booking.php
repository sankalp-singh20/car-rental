<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../php/db_connect.php';  // Adjust this path if necessary

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Invalid input data']);
    exit;
}

// Retrieve the user ID from the provided data
$user_id = $data['user_id'];

$stmt = $conn->prepare("INSERT INTO booking_requests (user_id, car_id, pickup_date, dropoff_date, duration, total_cost, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$status = 'approved';
$stmt->bind_param("iissidss", $user_id, $data['car_id'], $data['pickup_date'], $data['dropoff_date'], $data['rental_duration'], $data['total_cost'], $data['message'], $status);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>