<?php
session_start();
include './php/db_connect.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Check if the car ID is provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['car_id'])) {
    $car_id = $_POST['car_id'];

    // Verify the car belongs to the logged-in user
    $verify_query = "SELECT car_id FROM cars WHERE car_id = ? AND user_id = ?";
    $stmt = $conn->prepare($verify_query);
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    $stmt->bind_param("ii", $car_id, $user_id);
    $stmt->execute();
    $verify_result = $stmt->get_result();

    if ($verify_result->num_rows === 0) {
        die("Car not found or access denied.");
    }

    // Fetch all images related to the car
    $fetch_images_query = "SELECT image_path FROM car_images WHERE car_id = ?";
    $stmt = $conn->prepare($fetch_images_query);
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $images_result = $stmt->get_result();

    // Delete images from the filesystem
    while ($image = $images_result->fetch_assoc()) {
        $image_path = $image['image_path'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // Delete images from the `car_images` table
    $delete_images_query = "DELETE FROM car_images WHERE car_id = ?";
    $stmt = $conn->prepare($delete_images_query);
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    $stmt->bind_param("i", $car_id);
    $stmt->execute();

    // Fetch all documents related to the car
    $fetch_documents_query = "SELECT document_path FROM car_documents WHERE car_id = ?";
    $stmt = $conn->prepare($fetch_documents_query);
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $documents_result = $stmt->get_result();

    // Delete documents from the filesystem
    while ($document = $documents_result->fetch_assoc()) {
        $document_path = $document['document_path'];
        if (file_exists($document_path)) {
            unlink($document_path);
        }
    }

    // Delete documents from the `car_documents` table
    $delete_documents_query = "DELETE FROM car_documents WHERE car_id = ?";
    $stmt = $conn->prepare($delete_documents_query);
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    $stmt->bind_param("i", $car_id);
    $stmt->execute();

    // Delete car details from the `cars` table
    $delete_car_query = "DELETE FROM cars WHERE car_id = ? AND user_id = ?";
    $stmt = $conn->prepare($delete_car_query);
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    $stmt->bind_param("ii", $car_id, $user_id);
    $stmt->execute();

    // Close the statement and connection
    $stmt->close();
    $conn->close();

    // Redirect back to the My Cars page with a success message
    $_SESSION['message'] = "Car removed successfully.";
    header("Location: user_cars.php");
    exit();
} else {
    die("Invalid request.");
}
?>
