<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../php/db_connect.php';

// Fetch total users
$user_query = "SELECT COUNT(*) AS total_users FROM verification_requests";
$user_result = $conn->query($user_query);
$user_count = $user_result->fetch_assoc()['total_users'];

// Fetch total cars
$car_query = "SELECT COUNT(*) AS total_cars FROM cars";
$car_result = $conn->query($car_query);
$car_count = $car_result->fetch_assoc()['total_cars'];

// Fetch total bookings
$booking_query = "SELECT COUNT(*) AS total_bookings FROM booking_requests";
$booking_result = $conn->query($booking_query);
$booking_count = $booking_result->fetch_assoc()['total_bookings'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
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

    <div class="main-content">
        <div class="header">
            <h2>Dashboard / Overview</h2>
        </div>

        <div class="cards">
            <div class="card">
                <img src="../images/user.png" alt="Users">
                <h3><?php echo $user_count; ?> Users</h3>
                <a href="./users.php">View Details</a>
            </div>
    
            <div class="card">
                <img src="../images/vehicle.png" alt="Vehicles">
                <h3><?php echo $car_count; ?> Vehicles</h3>
                <a href="./admin_cars.php">View Details</a>
            </div>
            <div class="card">
                <img src="../images/booking.png" alt="Bookings">
                <h3><?php echo $booking_count; ?> Bookings</h3>
                <a href="./bookings.php">View Details</a>
            </div>
        </div>
    </div>
</body>
</html>