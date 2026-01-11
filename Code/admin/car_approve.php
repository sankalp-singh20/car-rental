<!-- <?php
include '../php/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['car_id'])) {
    $car_id = $_POST['car_id'];
    $status = $_POST['status'];
    $rejection_reason = $_POST['rejection_reason'];

    // Update car status
    $stmt = $conn->prepare("UPDATE cars SET status = ?, rejection_reason = ? WHERE car_id = ?");
    $stmt->bind_param("ssi", $status, $rejection_reason, $car_id);
    $stmt->execute();
    $stmt->close();

    echo "Car status updated!";
}

// Fetch pending cars
$result = $conn->query("SELECT * FROM cars WHERE status = 'pending'");
while ($car = $result->fetch_assoc()) {
    echo "<form method='post'>";
    echo "<h3>" . $car['car_name'] . "</h3>";
    echo "<p>" . $car['car_description'] . "</p>";
    echo "<input type='hidden' name='car_id' value='" . $car['car_id'] . "'>";
    echo "<select name='status'>
            <option value='approved'>Approve</option>
            <option value='rejected'>Reject</option>
          </select>";
    echo "<textarea name='rejection_reason' placeholder='Rejection Reason (if rejected)'></textarea>";
    echo "<button type='submit'>Update</button>";
    echo "</form><hr>";
}
?> -->
