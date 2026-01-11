<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../php/db_connect.php";  // Ensure this file connects to your database

// Get the verification request ID from the URL
$request_id = $_GET['id'] ?? 0;

// Fetch the verification request details from the database
$sql = "
    SELECT r.fullname, r.email, v.address, v.phone,
           v.citizenship_front, v.citizenship_back, 
           v.status, v.rejection_reason, 'renter' AS role, v.license_front, v.license_back
    FROM verification_requests v
    JOIN renters r ON v.renter_id = r.renter_id
    WHERE v.request_id = ?
    UNION
    SELECT l.fullname, l.email, v.address, v.phone,
           v.citizenship_front, v.citizenship_back, 
           v.status, v.rejection_reason, 'lessor' AS role, NULL AS license_front, NULL AS license_back
    FROM verification_requests v
    JOIN lessors l ON v.lessor_id = l.lessor_id
    WHERE v.request_id = ?
";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
}
$stmt->bind_param("ii", $request_id, $request_id);
$stmt->execute();
$result = $stmt->get_result();
$verification = $result->fetch_assoc();

if (!$verification) {
    echo "Verification request not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Verification Request</title>
    <style>
        .container { width: 80%; margin: auto; }
        .info, .images, .actions { margin-bottom: 20px; }
        .info label { font-weight: bold; display: inline-block; width: 120px; }
        .images img { width: 300px; height: 200px; border: 1px solid #ddd; margin-right: 25px; }
        .approve-btn { background-color: green; color: white; padding: 10px 15px; border: none; cursor: pointer; }
        .reject-btn { background-color: red; color: white; padding: 10px 15px; border: none; cursor: pointer; }
        .reject-reason { width: 200px; margin-left: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Verification Details</h2>

    <div class="info">
        <p><label>Username:</label> <?php echo htmlspecialchars($verification['fullname']); ?></p>
        <p><label>Email:</label> <?php echo htmlspecialchars($verification['email']); ?></p>
        <p><label>Address:</label> <?php echo htmlspecialchars($verification['address']); ?></p>
        <p><label>Phone:</label> <?php echo htmlspecialchars($verification['phone']); ?></p>
    </div>

    <div class="images">
        <?php if ($verification['role'] == 'lessor'): ?>
            <h3>Citizenship Card</h3>
            <img src="uploads/<?php echo htmlspecialchars($verification['citizenship_front']); ?>" alt="Citizenship Front">
            <img src="uploads/<?php echo htmlspecialchars($verification['citizenship_back']); ?>" alt="Citizenship Back">
        <?php endif; ?>

        <?php if ($verification['role'] == 'renter' && !empty($verification['license_front']) && !empty($verification['license_back'])): ?>
            <h3>Driving License</h3>
            <img src="uploads/<?php echo htmlspecialchars($verification['license_front']); ?>" alt="License Front">
            <img src="uploads/<?php echo htmlspecialchars($verification['license_back']); ?>" alt="License Back">
        <?php endif; ?>
    </div>

    <div class="actions">
        <form id="approval-form" action="process_request.php" method="post" onsubmit="return validateForm()">
            <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
            <button type="submit" name="action" value="accept" class="approve-btn">Approve</button>
            <button type="submit" name="action" value="reject" class="reject-btn">Reject</button>
            <input type="text" id="rejection-reason" name="reason" placeholder="Rejection reason (if rejected)" class="reject-reason">
        </form>
    </div>
</div>

<script>
    function validateForm() {
        const action = document.activeElement.value;
        const rejectionReason = document.getElementById('rejection-reason').value.trim();

        if (action === 'reject' && rejectionReason === '') {
            alert('Please provide a rejection reason.');
            return false;
        }

        return true;
    }
</script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>