<?php
session_start();
include './php/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];

    // Fetch booking details
    $stmt = $conn->prepare("SELECT * FROM booking_requests WHERE booking_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    $booking_result = $stmt->get_result();
    $booking = $booking_result->fetch_assoc();
    $stmt->close();

    if (!$booking) {
        echo "Booking not found or access denied.";
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pickup_date = $_POST['pickup_date'];
        $dropoff_date = $_POST['dropoff_date'];
        $description = $_POST['description'];

        // Calculate the rental duration and total cost
        $pickup_date_time = new DateTime($pickup_date);
        $dropoff_date_time = new DateTime($dropoff_date);
        $interval = $pickup_date_time->diff($dropoff_date_time);
        $days = $interval->days;
        $total_cost = $days * $booking['price_per_day'];

        // Update booking details in the database
        $stmt = $conn->prepare("UPDATE booking_requests SET pickup_date = ?, dropoff_date = ?, duration = ?, total_cost = ?, message = ? WHERE booking_id = ? AND user_id = ?");
        $stmt->bind_param("ssidsii", $pickup_date, $dropoff_date, $days, $total_cost, $description, $booking_id, $user_id);

        if ($stmt->execute()) {
            echo "Booking updated successfully.";
            header("Location: my_bookings.php");
            exit();
        } else {
            echo "Error updating booking: " . $stmt->error;
        }

        $stmt->close();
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
    <title>Edit Booking</title>
</head>
<body>
    <h1>Edit Booking</h1>
    <form action="edit_booking.php?booking_id=<?php echo $booking_id; ?>" method="post">
        <label for="pickup-date">Pick Up Date:</label>
        <input type="date" id="pickup-date" name="pickup_date" value="<?php echo $booking['pickup_date']; ?>" required>
        <label for="dropoff-date">Drop Off Date:</label>
        <input type="date" id="dropoff-date" name="dropoff_date" value="<?php echo $booking['dropoff_date']; ?>" required>
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($booking['message']); ?></textarea>
        <button type="submit">Update Booking</button>
    </form>
</body>
</html>