<?php
session_start();
include '../php/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$car_id = $_GET['car_id'] ?? null;

if (!$car_id) {
    die("Car ID is required.");
}

// Fetch booking details for the specified car
$query = "
    SELECT b.*, u.fullname, u.email, v.phone
    FROM booking_requests b
    JOIN users u ON b.user_id = u.user_id
    JOIN verification_requests v ON u.user_id = v.user_id
    WHERE b.car_id = ? 
    ORDER BY b.created_at DESC";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $car_id);
$stmt->execute();

$result = $stmt->get_result();

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History</title>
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
        a {
            color: #4CAF50;
            text-decoration: none;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background-color: #45a049;
        }
        .no-bookings {
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>Booking History for this Car</h1>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Booking Date</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['pickup_date']); ?></td>
                    <td><?php echo htmlspecialchars($row['dropoff_date']); ?></td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td>
                        <a href="./view_booking_by_admin.php?booking_id=<?php echo $row['booking_id']; ?>">View</a>
                        <?php if ($row['status'] !== 'completed'): ?>
                            <form method="post" action="complete_booking.php" style="display:inline;">
                                <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                                <button type="submit" name="complete">Completed</button>
                            </form>
                        <?php else: ?>
                            <span>Completed</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="no-bookings">No bookings found for this car.</p>
    <?php endif; ?>
</body>
</html>