<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../php/db_connect.php'; // Database connection

$query = "SELECT c.car_id, c.car_name, c.fuel_type, c.seating_capacity, c.registration_number, l.fullname AS lessor_name, c.status 
          FROM cars c 
          JOIN lessors l ON c.lessor_id = l.lessor_id";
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
    <title>Admin - Cars</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<style>
    .user-title { margin-left: 250px; font-size: 30px; }
    .status {
        padding: 5px 10px;
        border-radius: 4px;
        color: black;
        background-color: orange;
    }
    .view-btn {
        color: white;
        background-color: blue;
        padding: 5px 10px;
        border-radius: 4px;
        text-decoration: none;
    }
    table { width: -webkit-fill-available; border-collapse: collapse; margin-left: 250px; }
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { background-color: #f2f2f2; }
    .view-btn { color: white; background-color: blue; padding: 5px; text-decoration: none; border-radius: 5px; }
    .delete-btn { color: white; background-color: red; padding: 5px; text-decoration: none; border-radius: 5px; }
</style>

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

<h2 class="user-title">Cars</h2>
<table>
    <thead>
        <tr>
            <th>S.N</th>
            <th>Car Name</th>
            <th>Fuel</th>
            <th>Seating Capacity</th>
            <th>Registration No</th>
            <th>Lessor</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $sn = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$sn}</td>
                <td>{$row['car_name']}</td>
                <td>{$row['fuel_type']}</td>
                <td>{$row['seating_capacity']}</td>
                <td>{$row['registration_number']}</td>
                <td>{$row['lessor_name']}</td>
                <td><span class='status " . strtolower($row['status']) . "'>{$row['status']}</span></td>
                <td>
                    <a href='view_car.php?car_id={$row['car_id']}' class='view-btn'>View</a>
                    <form action='delete_car.php' method='POST' onsubmit='return confirm(\"Are you sure you want to delete this car?\");' style='display:inline;'>
                        <input type='hidden' name='car_id' value='{$row['car_id']}'>
                        <button type='submit' class='delete-btn'>Delete</button>
                    </form>
                </td>
              </tr>";
        $sn++;
    }
    ?>
    </tbody>
</table>
</body>
</html>

<?php
$conn->close();
?>