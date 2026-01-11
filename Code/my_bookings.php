<?php
session_start();
include './php/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's bookings
$query = "
    SELECT br.*, c.car_name, c.registration_number, c.price_per_day, p.amount AS total_cost
    FROM booking_requests br
    JOIN cars c ON br.car_id = c.car_id
    JOIN payments p ON br.booking_id = p.booking_id
    WHERE br.renter_id = ?
    ORDER BY br.created_at DESC
";
$stmt = $conn->prepare($query);
if ($stmt === false) {
    die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <style>
        h1 {
            margin-top: 25px;
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #fff;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .no-bookings {
            text-align: center;
            color: #666;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .action-buttons button {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            border-radius: 3px;
        }
        .view-btn {
            background-color: #007BFF;
            color: white;
        }
    </style>
</head>
<body>
<?php include './parts/nav_renter.php'; ?>
    <h1>My Bookings</h1>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Car Name</th>
                <th>Registration Number</th>
                <th>Pick-up Date</th>
                <th>Drop-off Date</th>
                <th>Duration</th>
                <th>Total Cost</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['car_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['registration_number']); ?></td>
                    <td><?php echo $row['pickup_date']; ?></td>
                    <td><?php echo $row['dropoff_date']; ?></td>
                    <td><?php echo $row['duration']; ?> days</td>
                    <td>Rs.<?php echo $row['total_cost']; ?></td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td class="action-buttons">
                        <button class="view-btn" onclick="viewBooking(<?php echo $row['booking_id']; ?>)">View</button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="no-bookings">You have no bookings yet.</p>
    <?php endif; ?>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
<script>
    function viewBooking(bookingId) {
        window.location.href = 'view_booking.php?booking_id=' + bookingId;
    }
</script>