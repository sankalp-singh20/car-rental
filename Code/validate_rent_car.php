<?php
session_start();
include './php/db_connect.php';

header('Content-Type: application/json');

$response = ['success' => false, 'errors' => []];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lessor_id = $_SESSION['user_id']; // Assumes user is logged in
    $car_name = $_POST['car_name'];
    $fuel_type = $_POST['fuel_type'];
    $seating_capacity = $_POST['seating_capacity'];
    $registration_number = $_POST['registration_number'];
    $availability_start = $_POST['availability_start'];
    $availability_end = $_POST['availability_end'];
    $price_per_day = $_POST['price-per-day'];
    $drop_off_location = $_POST['drop_off_location'];
    $car_description = $_POST['car_description'];

    // Check if duration is valid (server-side validation)
    $startDate = strtotime($availability_start);
    $endDate = strtotime($availability_end);
    $duration = ($endDate - $startDate) / (60 * 60 * 24);

    if ($duration < 7) {
        $response['errors'][] = 'Availability must be at least 7 days.';
        echo json_encode($response);
        exit();
    }

    // Insert car data
    $stmt = $conn->prepare("INSERT INTO cars (lessor_id, car_name, fuel_type, seating_capacity, registration_number, price_per_day, drop_off_location, car_description, availability_start_date, availability_end_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    if ($stmt === false) {
        $response['errors'][] = 'Database error: ' . $conn->error;
        echo json_encode($response);
        exit();
    }
    $stmt->bind_param("issisissss", $lessor_id, $car_name, $fuel_type, $seating_capacity, $registration_number, $price_per_day, $drop_off_location, $car_description, $availability_start, $availability_end);
    if (!$stmt->execute()) {
        if ($stmt->errno === 1062) { // Duplicate entry error code
            $response['errors'][] = 'Error: Registration number already exists.';
        } else {
            $response['errors'][] = 'Database error: ' . $stmt->error;
        }
        echo json_encode($response);
        $stmt->close();
        exit();
    }
    $car_id = $stmt->insert_id;
    $stmt->close();

    // Upload images
    foreach ($_FILES['image']['tmp_name'] as $index => $tmp_name) {
        $image_name = $_FILES['image']['name'][$index];
        $image_path = "admin/uploads/" . basename($image_name);
        move_uploaded_file($tmp_name, $image_path);

        // Insert image path into database
        $stmt = $conn->prepare("INSERT INTO car_images (car_id, image_path) VALUES (?, ?)");
        if ($stmt === false) {
            $response['errors'][] = 'Database error: ' . $conn->error;
            echo json_encode($response);
            exit();
        }
        $stmt->bind_param("is", $car_id, $image_path);
        $stmt->execute();
        $stmt->close();
    }

    // Upload proof of ownership documents
    foreach ($_FILES['document']['tmp_name'] as $index => $tmp_name) {
        $document_name = $_FILES['document']['name'][$index];
        $document_path = "admin/uploads/proof/" . basename($document_name);
        move_uploaded_file($tmp_name, $document_path);

        // Insert document path into database
        $stmt = $conn->prepare("INSERT INTO car_documents (car_id, document_path) VALUES (?, ?)");
        if ($stmt === false) {
            $response['errors'][] = 'Database error: ' . $conn->error;
            echo json_encode($response);
            exit();
        }
        $stmt->bind_param("is", $car_id, $document_path);
        $stmt->execute();
        $stmt->close();
    }

    $response['success'] = true;
    echo json_encode($response);
    exit();
}

$response['errors'][] = 'Invalid request method.';
echo json_encode($response);
exit();
?>