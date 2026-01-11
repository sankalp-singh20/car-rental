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
        SELECT br.*, r.fullname AS renter_fullname, r.email AS renter_email, vr.phone AS renter_phone, c.car_name, c.registration_number, c.price_per_day, c.drop_off_location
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
    <title>Booking Bill</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .bill-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .bill-details p {
            margin: 10px 0;
        }
        .bill-details strong {
            display: inline-block;
            width: 150px;
        }
        .download-button {
            display: block;
            width: 50%;
            margin: auto;
            padding: 10px;
            margin-top: 20px;
            text-align: center;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
        }
        .download-button:hover {
            background-color: #45a049;
        }
    </style>
    <script>
        function redirectToHome() {
            window.location.href = 'home_renter.php';
        }

        window.addEventListener('popstate', function(event) {
            redirectToHome();
        });

        history.pushState({}, '');
    </script>
</head>
<body>
    <div class="bill-container">
        <h1>Booking Bill</h1>
        <div class="bill-details">
            <p><strong>Booking ID:</strong> <?php echo htmlspecialchars($booking['booking_id']); ?></p>
            <p><strong>User Name:</strong> <?php echo htmlspecialchars($booking['renter_fullname']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['renter_email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($booking['renter_phone']); ?></p>
            <p><strong>Car Name:</strong> <?php echo htmlspecialchars($booking['car_name']); ?></p>
            <p><strong>Registration Number:</strong> <?php echo htmlspecialchars($booking['registration_number']); ?></p>
            <p><strong>Pick-up / Drop-off Location:</strong> <?php echo htmlspecialchars($booking['drop_off_location']); ?></p>
            <p><strong>Pick-up Date:</strong> <?php echo htmlspecialchars($booking['pickup_date']); ?></p>
            <p><strong>Drop-off Date:</strong> <?php echo htmlspecialchars($booking['dropoff_date']); ?></p>
            <p><strong>Duration:</strong> <?php echo htmlspecialchars($booking['duration']); ?> days</p>
            <p><strong>Price Per Day:</strong> Rs.<?php echo htmlspecialchars($booking['price_per_day']); ?></p>
            <p><strong>Total Cost:</strong> Rs.<?php echo htmlspecialchars($payment['amount']); ?></p>
        </div>
        <a href="generate_pdf.php?booking_id=<?php echo $booking_id; ?>" class="download-button">Download Bill</a>
    </div>
</body>
</html>