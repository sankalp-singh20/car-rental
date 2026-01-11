<?php
session_start();
include "../php/db_connect.php";

// Check admin authentication
if (!isset($_SESSION['admin_id'])) {
    die("Unauthorized access.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $role = $_POST['role'];

    $conn->begin_transaction();

    try {
        if ($role === 'renter') {
            // Delete related payments
            $stmt = $conn->prepare("DELETE FROM payments WHERE renter_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

            // Delete related bookings
            $stmt = $conn->prepare("DELETE FROM booking_requests WHERE renter_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

            // Delete verification request
            $stmt = $conn->prepare("DELETE FROM verification_requests WHERE renter_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

            // Delete renter
            $stmt = $conn->prepare("DELETE FROM renters WHERE renter_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

        } elseif ($role === 'lessor') {
            // Get all cars belonging to the lessor
            $stmt = $conn->prepare("SELECT car_id FROM cars WHERE lessor_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $car_ids = [];
            while ($row = $result->fetch_assoc()) {
                $car_ids[] = $row['car_id'];
            }
            $stmt->close();

            if (!empty($car_ids)) {
                // Delete payments related to these cars
                $stmt = $conn->prepare("
                    DELETE payments 
                    FROM payments 
                    INNER JOIN booking_requests ON payments.booking_id = booking_requests.booking_id 
                    WHERE booking_requests.car_id IN (" . implode(',', array_fill(0, count($car_ids), '?')) . ")
                ");
                if (!$stmt) {
                    throw new Exception("Prepare failed: " . $conn->error);
                }
                $stmt->bind_param(str_repeat('i', count($car_ids)), ...$car_ids);
                $stmt->execute();
                $stmt->close();

                // Delete bookings for these cars
                $stmt = $conn->prepare("DELETE FROM booking_requests WHERE car_id IN (" . implode(',', array_fill(0, count($car_ids), '?')) . ")");
                if (!$stmt) {
                    throw new Exception("Prepare failed: " . $conn->error);
                }
                $stmt->bind_param(str_repeat('i', count($car_ids)), ...$car_ids);
                $stmt->execute();
                $stmt->close();

                // Delete car images and documents
                $stmt = $conn->prepare("DELETE FROM car_images WHERE car_id IN (" . implode(',', array_fill(0, count($car_ids), '?')) . ")");
                if (!$stmt) {
                    throw new Exception("Prepare failed: " . $conn->error);
                }
                $stmt->bind_param(str_repeat('i', count($car_ids)), ...$car_ids);
                $stmt->execute();
                $stmt->close();

                $stmt = $conn->prepare("DELETE FROM car_documents WHERE car_id IN (" . implode(',', array_fill(0, count($car_ids), '?')) . ")");
                if (!$stmt) {
                    throw new Exception("Prepare failed: " . $conn->error);
                }
                $stmt->bind_param(str_repeat('i', count($car_ids)), ...$car_ids);
                $stmt->execute();
                $stmt->close();

                // Delete the cars
                $stmt = $conn->prepare("DELETE FROM cars WHERE lessor_id = ?");
                if (!$stmt) {
                    throw new Exception("Prepare failed: " . $conn->error);
                }
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $stmt->close();
            }

            // Delete verification request
            $stmt = $conn->prepare("DELETE FROM verification_requests WHERE lessor_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();

            // Delete lessor
            $stmt = $conn->prepare("DELETE FROM lessors WHERE lessor_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $stmt->close();
        }

        $conn->commit();
        header("Location: users.php?delete_success=1");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        error_log("Error deleting user: " . $e->getMessage());
        die("Error deleting user: " . $e->getMessage());
    }
} else {
    die("Invalid request method.");
}
?>