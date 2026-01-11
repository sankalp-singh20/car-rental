<?php
session_start();
include './php/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Updated query to include booking status
// Updated query to include booking status
$query = "
    SELECT c.*, 
           COALESCE(MAX(b.status), 'Available') AS booking_status 
    FROM cars c 
    LEFT JOIN booking_requests b ON c.car_id = b.car_id AND b.status = 'approved'
    WHERE c.lessor_id = ? 
    GROUP BY c.car_id
    ORDER BY c.created_at DESC";

$stmt = $conn->prepare($query);
if ($stmt === false) {
    die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
}
$stmt->bind_param("i", $user_id);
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
    <title>My Cars</title>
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
        a {
            color: #4CAF50;
            text-decoration: none;
        }
        .button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 5px;
        }
        .button:hover {
            background-color: #45a049;
        }
        .no-cars {
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>
    <?php include './parts/nav_lessor.php'; ?>
    <h1>My Cars</h1>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>SN</th>
                <th>Car Name</th>
                <th>Fuel Type</th>
                <th>Seating Capacity</th>
                <th>Registration Number</th>
                <th>Price Per Day</th>
                <th>Car Status</th>
                <th>Booking Status</th>
                <th>Actions</th>
            </tr>
            <?php $sn = 1; ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo htmlspecialchars($row['car_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['fuel_type']); ?></td>
                    <td><?php echo $row['seating_capacity']; ?></td>
                    <td><?php echo htmlspecialchars($row['registration_number']); ?></td>
                    <td>Rs.<?php echo $row['price_per_day']; ?></td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td><?php echo ucfirst($row['booking_status']); ?></td>
                    <td>
                        <a href="edit_car.php?car_id=<?php echo $row['car_id']; ?>" class="button">Edit</a>
                        <a href="booking_history.php?car_id=<?php echo $row['car_id']; ?>" class="button">History</a>
                        <!-- <form method="post" action="remove_car.php" style="display:inline;">
                            <input type="hidden" name="car_id" value="<?php echo $row['car_id']; ?>">
                            <button type="submit" name="remove">Remove</button>
                        </form> -->
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p class="no-cars">You have no cars listed yet.</p>
    <?php endif; ?>
</body>
</html>