<?php
session_start();
include './php/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];

    // Fetch booking details
    $query = "
        SELECT br.*, r.fullname AS renter_fullname, r.email AS renter_email, vr.phone AS renter_phone, c.car_name, c.registration_number, c.lessor_id AS owner_id, c.drop_off_location
        FROM booking_requests br
        JOIN renters r ON br.renter_id = r.renter_id
        JOIN verification_requests vr ON br.renter_id = vr.renter_id
        JOIN cars c ON br.car_id = c.car_id
        WHERE br.booking_id = ?
    ";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
    }
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();

    if (!$booking) {
        echo "Booking not found.";
        exit();
    }

    // Fetch total cost from payments table
    $payment_query = "SELECT amount FROM payments WHERE booking_id = ?";
    $stmt = $conn->prepare($payment_query);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
    }
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $payment_result = $stmt->get_result();
    $payment = $payment_result->fetch_assoc();
    $stmt->close();

    if (!$payment) {
        echo "Payment not found.";
        exit();
    }

    // Fetch car owner details
    $owner_id = $booking['owner_id'];
    if (!$owner_id) {
        echo "Car owner not found.";
        exit();
    }

    $owner_query = "
        SELECT l.fullname, l.email, vr.phone
        FROM lessors l
        JOIN verification_requests vr ON l.lessor_id = vr.lessor_id
        WHERE l.lessor_id = ?
    ";
    $stmt = $conn->prepare($owner_query);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
    }
    $stmt->bind_param("i", $owner_id);
    $stmt->execute();
    $owner_result = $stmt->get_result();
    $owner = $owner_result->fetch_assoc();
    $stmt->close();

    if (!$owner) {
        echo "Car owner not found.";
        exit();
    }
} else {
    echo "Booking ID is required.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .details-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .details-container p {
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <h1>Booking Details</h1>
    <div class="details-container">
        <h2>Car Owner Details</h2>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($owner['fullname']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($owner['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($owner['phone']); ?></p>
    </div>
    <div class="details-container">
        <h2>Booking Details</h2>
        <p><strong>Booking ID:</strong> <?php echo $booking['booking_id']; ?></p>
        <p><strong>Car Name:</strong> <?php echo htmlspecialchars($booking['car_name']); ?></p>
        <p><strong>Registration Number:</strong> <?php echo htmlspecialchars($booking['registration_number']); ?></p>
        <p><strong>Pick-up Date:</strong> <?php echo $booking['pickup_date']; ?></p>
        <p><strong>Drop-off Date:</strong> <?php echo $booking['dropoff_date']; ?></p>
        <p><strong>Pick-up / Drop-off Location:</strong> <?php echo htmlspecialchars($booking['drop_off_location']); ?></p>
        <p><strong>Duration:</strong> <?php echo $booking['duration']; ?> days</p>
        <p><strong>Total Cost:</strong> Rs.<?php echo $payment['amount']; ?></p>
        <p><strong>Status:</strong> <?php echo ucfirst($booking['status']); ?></p>
    </div>
</body>
</html>