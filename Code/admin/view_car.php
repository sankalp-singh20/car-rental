<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../php/db_connect.php'; // Database connection

// Fetch car ID from GET request
$car_id = $_GET['car_id'] ?? null;

if ($car_id) {
    // Fetch car details
    $carQuery = $conn->prepare("SELECT * FROM cars WHERE car_id = ?");
    $carQuery->bind_param("i", $car_id);
    $carQuery->execute();
    $carDetails = $carQuery->get_result()->fetch_assoc();
    $carQuery->close();

    // Fetch lessor details and verification details
    $lessorQuery = $conn->prepare("
        SELECT l.fullname, l.email, v.address, v.phone 
        FROM lessors l 
        JOIN verification_requests v ON l.lessor_id = v.lessor_id 
        WHERE l.lessor_id = ?
    ");
    $lessorQuery->bind_param("i", $carDetails['lessor_id']);
    $lessorQuery->execute();
    $lessorDetails = $lessorQuery->get_result()->fetch_assoc();
    $lessorQuery->close();

    // Fetch car images
    $imageQuery = $conn->prepare("SELECT image_path FROM car_images WHERE car_id = ?");
    $imageQuery->bind_param("i", $car_id);
    $imageQuery->execute();
    $images = $imageQuery->get_result();
    $imageQuery->close();

    // Fetch car documents
    $documentQuery = $conn->prepare("SELECT document_path FROM car_documents WHERE car_id = ?");
    $documentQuery->bind_param("i", $car_id);
    $documentQuery->execute();
    $documents = $documentQuery->get_result();
    $documentQuery->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Car</title>
    <link rel="stylesheet" href="view_car.css"> <!-- Your CSS file for styling -->

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .car-details-container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
        }

        h2, h3 {
            color: #333;
            margin-bottom: 10px;
        }

        p {
            margin: 15px 10px;
        }

        .proof-of-ownership, .car-images {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .car-images img, .proof-of-ownership img {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        form {
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .approve-btn, .reject-btn {
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

        .approve-btn {
            background-color: #28a745;
            color: white;
        }

        .reject-btn {
            background-color: #dc3545;
            color: white;
        }

        .reject-reason {
            flex: 1;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .proof-of-ownership, .car-images {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .car-images img, .proof-of-ownership img {
            width: 300px;
            height: 200px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<h2>Car Details</h2>
<div class="car-details-container">
    <h2>LESSOR DETAILS:</h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($lessorDetails['fullname']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($lessorDetails['email']) ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($lessorDetails['address']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($lessorDetails['phone']) ?></p>

    <h3>CAR INFO:</h3>
    <p><strong>Car Name/Model:</strong> <?= htmlspecialchars($carDetails['car_name']) ?></p>
    <p><strong>Fuel Type:</strong> <?= htmlspecialchars($carDetails['fuel_type']) ?></p>
    <p><strong>Seating Capacity:</strong> <?= htmlspecialchars($carDetails['seating_capacity']) ?></p>
    <p><strong>Registration Number:</strong> <?= htmlspecialchars($carDetails['registration_number']) ?></p>

    <h3>Proof of Ownership</h3>
    <div class="proof-of-ownership">
        <?php while ($document = $documents->fetch_assoc()) { ?>
            <img src="../<?= htmlspecialchars($document['document_path']) ?>" alt="Proof Document">
        <?php } ?>
    </div>

    <h3>Car Images</h3>
    <div class="car-images">
        <?php while ($image = $images->fetch_assoc()) { ?>
            <img src="../<?= htmlspecialchars($image['image_path']) ?>" alt="Car Image">
        <?php } ?>
    </div>

    <p><strong>Availability Start:</strong> <?= htmlspecialchars($carDetails['availability_start_date']) ?></p>
    <p><strong>Availability End:</strong> <?= htmlspecialchars($carDetails['availability_end_date']) ?></p>

    <p><strong>Price Per Day:</strong> <?= htmlspecialchars($carDetails['price_per_day']) ?></p>
    <p><strong>Drop-off Location:</strong> <?= htmlspecialchars($carDetails['drop_off_location']) ?></p>

    <h3>CAR DESCRIPTION</h3>
    <p><?= nl2br(htmlspecialchars($carDetails['car_description'])) ?></p>

    <form id="approval-form" action="approve_reject_car.php" method="post" onsubmit="return validateForm()">
        <input type="hidden" name="car_id" value="<?= $car_id ?>">
        <button type="submit" name="action" value="approve" class="approve-btn">Approve</button>
        <button type="submit" name="action" value="reject" class="reject-btn">Reject</button>
        <input type="text" id="rejection-reason" name="rejection_reason" placeholder="Reject Reason" class="reject-reason">
    </form>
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