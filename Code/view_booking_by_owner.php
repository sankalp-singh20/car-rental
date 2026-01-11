<?php
session_start();
include './php/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$booking_id = $_GET['booking_id'] ?? null;

if (!$booking_id) {
    die("Booking ID is required.");
}

// Fetch booking details
$query = "
    SELECT b.*, r.fullname, r.email, v.phone, c.drop_off_location
    FROM booking_requests b
    JOIN renters r ON b.renter_id = r.renter_id
    JOIN verification_requests v ON r.renter_id = v.renter_id
    JOIN cars c ON b.car_id = c.car_id
    WHERE b.booking_id = ?";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $booking_id);
$stmt->execute();

$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    die("Booking not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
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
        .details {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .details p {
            margin: 10px 0;
        }
        .details strong {
            display: inline-block;
            width: 150px;
        }
        .back-btn {
            display: block;
            width: 100px;
            margin: 20px auto;
            padding: 10px;
            text-align: center;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .back-btn:hover {
            background-color: #45a049;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
            color: #333;
        }
    </style>
</head>
<body>
    <h1>Booking Details</h1>
    <div class="details">
        <div class="section-title">Car Renter Details</div>
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($booking['fullname']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($booking['phone']); ?></p>

        <div class="section-title">Booking Details</div>
        <p><strong>Booking Date:</strong> <?php echo htmlspecialchars($booking['created_at']); ?></p>
        <p><strong>Start Date:</strong> <?php echo htmlspecialchars($booking['pickup_date']); ?></p>
        <p><strong>End Date:</strong> <?php echo htmlspecialchars($booking['dropoff_date']); ?></p>
        <p><strong>Pick-up / Drop-off Location:</strong> <?php echo htmlspecialchars($booking['drop_off_location']); ?></p>
        <p><strong>Status:</strong> <?php echo ucfirst($booking['status']); ?></p>
    </div>
    <a href="booking_history.php?car_id=<?php echo htmlspecialchars($booking['car_id']); ?>" class="back-btn">Back</a>
</body>
</html>