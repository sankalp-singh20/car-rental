<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../php/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['car_id'])) {
    $car_id = $_POST['car_id'];

    // Start a transaction
    $conn->begin_transaction();

    try {
        // Delete related payments
        $delete_payments_query = "DELETE FROM payments WHERE booking_id IN (SELECT booking_id FROM booking_requests WHERE car_id = ?)";
        $stmt = $conn->prepare($delete_payments_query);
        if (!$stmt) {
            throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();

        // Delete related booking requests
        $delete_booking_requests_query = "DELETE FROM booking_requests WHERE car_id = ?";
        $stmt = $conn->prepare($delete_booking_requests_query);
        if (!$stmt) {
            throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();

        // Fetch all images related to the car
        $fetch_images_query = "SELECT image_path FROM car_images WHERE car_id = ?";
        $stmt = $conn->prepare($fetch_images_query);
        if (!$stmt) {
            throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();
        $images_result = $stmt->get_result();

        // Delete images from the filesystem
        while ($image = $images_result->fetch_assoc()) {
            $image_path = '../uploads/' . $image['image_path'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        // Delete images from the `car_images` table
        $delete_images_query = "DELETE FROM car_images WHERE car_id = ?";
        $stmt = $conn->prepare($delete_images_query);
        if (!$stmt) {
            throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();

        // Fetch all documents related to the car
        $fetch_documents_query = "SELECT document_path FROM car_documents WHERE car_id = ?";
        $stmt = $conn->prepare($fetch_documents_query);
        if (!$stmt) {
            throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();
        $documents_result = $stmt->get_result();

        // Delete documents from the filesystem
        while ($document = $documents_result->fetch_assoc()) {
            $document_path = '../uploads/' . $document['document_path'];
            if (file_exists($document_path)) {
                unlink($document_path);
            }
        }

        // Delete documents from the `car_documents` table
        $delete_documents_query = "DELETE FROM car_documents WHERE car_id = ?";
        $stmt = $conn->prepare($delete_documents_query);
        if (!$stmt) {
            throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();

        // Delete car details from the `cars` table
        $delete_car_query = "DELETE FROM cars WHERE car_id = ?";
        $stmt = $conn->prepare($delete_car_query);
        if (!$stmt) {
            throw new Exception("Prepare failed: (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();

        // Commit the transaction
        $conn->commit();

        echo "Car deleted successfully.";
    } catch (Exception $e) {
        // Rollback the transaction if something failed
        $conn->rollback();
        echo "Error deleting car: " . $e->getMessage();
    }

    $conn->close();

    header("Location: admin_cars.php");
    exit();
} else {
    header("Location: admin_cars.php");
    exit();
}
?>