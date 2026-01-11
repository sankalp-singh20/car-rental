<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../php/db_connect.php";  // Ensure this file connects to your database

// Fetch verification requests from the database
$sql = "
    SELECT vr.*, r.fullname, r.email, r.renter_id, 'renter' AS role
    FROM verification_requests vr
    JOIN renters r ON vr.renter_id = r.renter_id
    UNION
    SELECT vr.*, l.fullname, l.email, l.lessor_id, 'lessor' AS role
    FROM verification_requests vr
    JOIN lessors l ON vr.lessor_id = l.lessor_id;
";
$result = $conn->query($sql);

if ($result === false) {
    die("Error: " . $conn->error); // Handle query error
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Verification Requests</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        .user-title { margin-left: 250px; font-size: 50px; }
        table { width: -webkit-fill-available; border-collapse: collapse; margin-left: 250px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
        .pending { color: black; background-color: orange; padding: 5px; border-radius: 5px; }
        .view-btn { color: white; background-color: blue; padding: 5px; text-decoration: none; border-radius: 5px; margin: 5px; }
        .delete-btn { color: white; background-color: red; padding: 5px; text-decoration: none; border-radius: 5px; margin: 5px; }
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

<h2 class="user-title">Users</h2>
<table>
    <thead>
        <tr>
            <th>S.N</th>
            <th>Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php
    if ($result->num_rows > 0) {
        $sn = 1;
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $sn++ . "</td>";
            echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['address']) . "</td>";
            echo "<td>" . htmlspecialchars($row['phone']) . "</td>";

            // Display status
            $status = $row['status'] == 'accepted' ? "approved" : "pending";
            echo "<td><span class='$status'>" . ucfirst($row['status']) . "</span></td>";

            // Display role
            echo "<td>" . ucfirst($row['role']) . "</td>";

            // View and Delete buttons
            echo "<td>
                    <a href='view_verification.php?id=" . $row['request_id'] . "' class='view-btn'>View</a>
                    <form action='delete_user.php' method='POST' onsubmit='return confirm(\"Are you sure you want to delete this user?\");' style='display:inline;'>
                        <input type='hidden' name='user_id' value='" . ($row['role'] === 'renter' ? $row['renter_id'] : $row['lessor_id']) . "'>
                        <input type='hidden' name='role' value='" . $row['role'] . "'>
                        <button type='submit' class='delete-btn'>Delete</button>
                    </form>
                  </td>";

            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='8'>No verification requests found.</td></tr>";
    }
    ?>
    </tbody>
</table>

</body>
</html>

<?php
$conn->close();
?>