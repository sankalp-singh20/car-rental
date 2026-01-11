<?php
session_start();
include './php/db_connect.php';
require './vendor/autoload.php'; // Include PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

header('Content-Type: application/json');

$response = ['success' => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $car_id = $_POST['car_id'];
    $pickup_date = $_POST['pickup_date'];
    $dropoff_date = $_POST['dropoff_date'];
    $description = $_POST['car_description'];
    $price_per_day = $_POST['price_per_day'];

    // Validate dates
    $pickup_date_time = new DateTime($pickup_date);
    $dropoff_date_time = new DateTime($dropoff_date);

    if ($dropoff_date_time <= $pickup_date_time) {
        $response['error'] = 'Drop-off date must be after the pick-up date.';
        echo json_encode($response);
        exit();
    }

    // Calculate the rental duration
    $interval = $pickup_date_time->diff($dropoff_date_time);
    $days = $interval->days;

    // Start a transaction
    $conn->begin_transaction();

    try {
        // Check for overlapping bookings
        $stmt = $conn->prepare("
            SELECT booking_id 
            FROM booking_requests 
            WHERE car_id = ? 
            AND status IN ('approved', 'pending') 
            AND pickup_date < ? 
            AND dropoff_date > ?
        ");
        $stmt->bind_param("iss", $car_id, $dropoff_date, $pickup_date);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $response['error'] = 'Selected dates conflict with an existing booking.';
            echo json_encode($response);
            exit();
        }
        $stmt->close();

        // Insert booking details into the database
        $stmt = $conn->prepare("INSERT INTO booking_requests (renter_id, car_id, pickup_date, dropoff_date, duration, message, status) VALUES (?, ?, ?, ?, ?, ?, 'approved')");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("iissis", $user_id, $car_id, $pickup_date, $dropoff_date, $days, $description);

        if (!$stmt->execute()) {
            throw new Exception($stmt->error);
        }

        $booking_id = $stmt->insert_id;
        $stmt->close();

        // Insert payment details into the payments table
        $total_cost = $days * $price_per_day;
        $stmt = $conn->prepare("INSERT INTO payments (booking_id, renter_id, amount, payment_status) VALUES (?, ?, ?, 'completed')");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("iid", $booking_id, $user_id, $total_cost);

        if (!$stmt->execute()) {
            throw new Exception($stmt->error);
        }

        $stmt->close();

        // Commit the transaction
        $conn->commit();

        // Fetch car details
        $stmt = $conn->prepare("SELECT lessor_id, car_name, drop_off_location FROM cars WHERE car_id = ?");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();
        $car_result = $stmt->get_result();
        $car = $car_result->fetch_assoc();
        $stmt->close();

        if (!$car) {
            throw new Exception("Car not found.");
        }

        $owner_id = $car['lessor_id'];
        if (!$owner_id) {
            throw new Exception("Car owner not found.");
        }

        // Fetch car owner details
        $query = "
            SELECT l.email AS owner_email, l.fullname AS owner_fullname, v.phone AS owner_phone, c.car_name, c.drop_off_location
            FROM cars c
            JOIN lessors l ON c.lessor_id = l.lessor_id
            JOIN verification_requests v ON l.lessor_id = v.lessor_id
            WHERE c.car_id = ?";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("i", $car_id);
        $stmt->execute();
        $owner_result = $stmt->get_result();
        $owner = $owner_result->fetch_assoc();

        if (!$owner) {
            throw new Exception("Car owner not found.");
        }

        // Fetch car renter details
        $query = "
            SELECT r.email AS renter_email, r.fullname AS renter_fullname, v.phone AS renter_phone
            FROM renters r
            JOIN verification_requests v ON r.renter_id = v.renter_id
            WHERE r.renter_id = ?";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $renter_result = $stmt->get_result();
        $renter = $renter_result->fetch_assoc();

        if (!$renter) {
            throw new Exception("Car renter not found.");
        }

        // Send email to car owner
        $mail = new PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through
            $mail->SMTPAuth = true;
            $mail->Username = 'albertbelbase018@gmail.com'; // SMTP username
            $mail->Password = 'nnyz rqaz pisl jfey'; // SMTP password (app password)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            //Recipients
            $mail->setFrom('albertbelbase018@gmail.com', 'Vehicle Rental System');
            $mail->addAddress($owner['owner_email'], $owner['owner_fullname']);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'New Booking for Your Car';
            $mail->Body    = "
                <h1>Your Car has been booked. Here are the Booking Details:</h1>
                <p><strong>Car Name:</strong> {$owner['car_name']}</p>
                <p><strong>Renter Name:</strong> {$renter['renter_fullname']}</p>
                <p><strong>Renter Email:</strong> {$renter['renter_email']}</p>
                <p><strong>Renter Phone:</strong> {$renter['renter_phone']}</p>
                <p><strong>Pickup Date:</strong> {$pickup_date}</p>
                <p><strong>Dropoff Date:</strong> {$dropoff_date}</p>
                <p><strong>Pick-up / Drop-off Location:</strong> {$owner['drop_off_location']}</p>
            ";

            $mail->send();
        } catch (Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }

        // Send email to car renter
        $mail = new PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through
            $mail->SMTPAuth = true;
            $mail->Username = 'albertbelbase018@gmail.com'; // SMTP username
            $mail->Password = 'nnyz rqaz pisl jfey'; // SMTP password (app password)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            //Recipients
            $mail->setFrom('albertbelbase018@gmail.com', 'Vehicle Rental System');
            $mail->addAddress($renter['renter_email'], $renter['renter_fullname']);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Your Booking Confirmation';
            $mail->Body    = "
                <h1>You have successfully booked a car. Here are the Booking Details:</h1>
                <p><strong>Car Name:</strong> {$owner['car_name']}</p>
                <p><strong>Owner Name:</strong> {$owner['owner_fullname']}</p>
                <p><strong>Owner Email:</strong> {$owner['owner_email']}</p>
                <p><strong>Owner Phone:</strong> {$owner['owner_phone']}</p>
                <p><strong>Pickup Date:</strong> {$pickup_date}</p>
                <p><strong>Dropoff Date:</strong> {$dropoff_date}</p>
                <p><strong>Pick-up / Drop-off Location:</strong> {$owner['drop_off_location']}</p>
            ";

            $mail->send();
        } catch (Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }

        $response['success'] = true;
        $response['booking_id'] = $booking_id;
    } catch (Exception $e) {
        // Rollback the transaction if something failed
        $conn->rollback();
        $response['error'] = $e->getMessage();
    }

    $conn->close();
}

echo json_encode($response);
?>