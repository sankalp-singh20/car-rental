<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../php/db_connect.php';

$query = "SELECT br.*, r.fullname, r.email, vr.phone, c.car_name, c.registration_number, p.amount AS total_cost
          FROM booking_requests br
          JOIN renters r ON br.renter_id = r.renter_id
          JOIN verification_requests vr ON br.renter_id = vr.renter_id
          JOIN cars c ON br.car_id = c.car_id
          JOIN payments p ON br.booking_id = p.booking_id
          GROUP BY br.booking_id
          ORDER BY br.created_at DESC";

$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Bookings</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: -webkit-fill-available;
            border-collapse: collapse;
            margin: 20px 0;
            margin-left: 250px;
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
            background-color: #2196F3;
            color: white;
        }
    </style>
</head>
<body>
<div class="sidebar">
        <h2>Car Rental co</h2>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="admin_cars.php">Users Vehicles</a></li>
            <!-- <li><a href="add_vehicle.php">Add Vehicle</a></li>
            <li><a href="admin_vehicle.php">Admin Vehicle</a></li> -->
            <li><a href="bookings.php">Bookings</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
    </div>
    <h1>Car Bookings</h1>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Phone</th>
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
                    <td><?php echo $row['booking_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['car_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['registration_number']); ?></td>
                    <td><?php echo $row['pickup_date']; ?></td>
                    <td><?php echo $row['dropoff_date']; ?></td>
                    <td><?php echo $row['duration']; ?> days</td>
                    <td>Rs.<?php echo $row['total_cost']; ?></td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td class="action-buttons">
                        <form action="view_booking.php" method="get" style="display:inline;">
                            <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
                            <button type="submit" class="view-btn">View</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No bookings found.</p>
    <?php endif; ?>
</body>
</html>
<?php
$conn->close();
?>