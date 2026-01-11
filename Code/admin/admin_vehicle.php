<?php
session_start();
include '../php/db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle car deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_car_id'])) {
    $car_id = $_POST['delete_car_id'];

    // Delete car images from the database and filesystem
    $fetch_images_query = "SELECT image_path FROM car_images WHERE car_id = ?";
    $stmt = $conn->prepare($fetch_images_query);
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        if (file_exists($row['image_path'])) {
            unlink($row['image_path']);
        }
    }

    $stmt->close();

    // Delete car images from the database
    $delete_images_query = "DELETE FROM car_images WHERE car_id = ?";
    $stmt = $conn->prepare($delete_images_query);
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $stmt->close();

    // Delete the car itself
    $delete_car_query = "DELETE FROM cars WHERE car_id = ?";
    $stmt = $conn->prepare($delete_car_query);
    $stmt->bind_param("i", $car_id);
    if ($stmt->execute()) {
        echo "Car deleted successfully.";
    } else {
        echo "Error deleting car: " . $stmt->error;
    }
    $stmt->close();

    header("Location: admin_vehicle.php");
    exit();
}

// Fetch cars added by admin
$query = "
    SELECT c.*, 
           (SELECT br.status 
            FROM booking_requests br 
            WHERE br.car_id = c.car_id 
            ORDER BY br.created_at DESC 
            LIMIT 1) AS booking_status
    FROM cars c
    WHERE c.added_by = 'admin'
    ORDER BY c.created_at DESC
";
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
    <title>Admin - Vehicles</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        h1,p {margin-left : 255px;}
        table { width: -webkit-fill-available; border-collapse: collapse;margin-left:250px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .action-buttons form { display: inline; }
        .edit-btn, .delete-btn, .history-btn { padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; }
        .edit-btn { background-color: #4CAF50; color: white; }
        .delete-btn { background-color: #f44336; color: white; }
        .history-btn { background-color: #007BFF; color: white; }
    </style>
</head>
<body>
<div class="sidebar">
        <h2>Car Rental co</h2>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="admin_cars.php">Users Vehicles</a></li>
            <li><a href="add_vehicle.php">Add Vehicle</a></li>
            <li><a href="admin_vehicle.php">Admin Vehicle</a></li>
            <li><a href="bookings.php">Bookings</a></li>
            <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
    </div>
    <h1>Admin Car</h1>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Car ID</th>
                <th>Car Name</th>
                <th>Registration Number</th>
                <th>Price Per Day</th>
                <th>Booking Status</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['car_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['car_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['registration_number']); ?></td>
                    <td>Rs. <?php echo $row['price_per_day']; ?></td>
                    <td><?php echo ucfirst($row['booking_status'] ?? 'No Booking'); ?></td>
                    <td class="action-buttons">
                        <form action="edit_admin_vehicle.php" method="get">
                            <input type="hidden" name="car_id" value="<?php echo $row['car_id']; ?>">
                            <button type="submit" class="edit-btn">Edit</button>
                        </form>
                        <form action="admin_vehicle.php" method="post" onsubmit="return confirm('Are you sure you want to delete this car?');">
                            <input type="hidden" name="delete_car_id" value="<?php echo $row['car_id']; ?>">
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                        <form action="admin_booking_history.php" method="get">
    <input type="hidden" name="car_id" value="<?php echo $row['car_id']; ?>">
    <button type="submit" class="history-btn">History</button>
</form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No cars added by admin yet.</p>
    <?php endif; ?>
</body>
</html>