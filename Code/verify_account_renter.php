<?php
session_start();
include "./php/db_connect.php";  // Ensure this file connects to your database

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'renter') {
    header("Location: login.php");  // Ensure user is logged in and is a renter
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details from the database
$query = $conn->prepare("SELECT fullname, email FROM renters WHERE renter_id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$query->bind_result($fullname, $email);
$query->fetch();
$query->close();

$phone_error = '';

// Check if a verification request already exists
$verification_query = $conn->prepare("SELECT address, phone, license_front, license_back FROM verification_requests WHERE renter_id = ?");
$verification_query->bind_param("i", $user_id);
$verification_query->execute();
$verification_query->bind_result($address, $phone, $lic_front, $lic_back);
$verification_exists = $verification_query->fetch();
$verification_query->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    // Validate phone number
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $phone_error = "Phone number must contain exactly 10 numeric digits.";
    } else {
        // Handle file uploads
        $lic_front = $_FILES['license-front']['name'] ? $_FILES['license-front']['name'] : $lic_front;
        $lic_back = $_FILES['license-back']['name'] ? $_FILES['license-back']['name'] : $lic_back;

        if ($_FILES['license-front']['tmp_name']) {
            move_uploaded_file($_FILES['license-front']['tmp_name'], "admin/uploads/$lic_front");
        }
        if ($_FILES['license-back']['tmp_name']) {
            move_uploaded_file($_FILES['license-back']['tmp_name'], "admin/uploads/$lic_back");
        }

        if ($verification_exists) {
            // Update existing verification request and set status to pending
            $stmt = $conn->prepare(
                "UPDATE verification_requests SET address = ?, phone = ?, license_front = ?, license_back = ?, status = 'pending' WHERE renter_id = ?"
            );
            $stmt->bind_param("ssssi", $address, $phone, $lic_front, $lic_back, $user_id);
        } else {
            // Insert new verification request
            $stmt = $conn->prepare(
                "INSERT INTO verification_requests (renter_id, address, phone, license_front, license_back, status) 
                 VALUES (?, ?, ?, ?, ?, 'pending')"
            );
            $stmt->bind_param("issss", $user_id, $address, $phone, $lic_front, $lic_back);
        }

        if ($stmt->execute()) {
            header("Location: home_renter.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Account</title>
    <style>
         * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="date"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .upload-container {
            display: flex;
            justify-content: space-between;
        }

        .upload-container input[type="file"] {
            width: 100%;
        }

        .error-message {
            color: red;
            font-size: 14px;
            margin-top: -10px;
            margin-bottom: 10px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 15px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .image-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .image-box {
            text-align: center;
        }

        .image-box img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border: 2px solid #0077cc;
            border-radius: 8px;
        }

        .image-box button {
            margin-top: 10px;
            padding: 5px 10px;
            background-color: #0077cc;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .image-box button:hover {
            background-color: #005fa3;
        }

        .ch-btn{
            display:none;
        }
    </style>
</head>
<body>
<?php include "./parts/nav_renter.php"; ?>

<div class="form-container">
    <h1>Verify your account</h1>
    <form action="#" method="post" enctype="multipart/form-data">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($fullname); ?>" readonly>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly>

        <label for="address">Address</label>
        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>" required>

        <label for="phone">Phone</label>
        <input type="number" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
        <div id="phone-error" class="error-message"></div>

        <h3>Driving License</h3>
        <div class="image-container">
            <?php if (!empty($lic_front)): ?>
                <div class="image-box">
                    <img src="admin/uploads/<?php echo htmlspecialchars($lic_front); ?>" id="preview-lic-front" alt="License Front">
                    <input type="file" id="license-front" name="license-front" accept="image/*" onchange="previewImage(event, 'preview-lic-front')">
                    <button type="button" class="ch-btn" onclick="triggerFileInput('license-front')">Change</button>
                </div>
            <?php else: ?>
                <div class="upload-container">
                    <input type="file" id="license-front" name="license-front" accept="image/*" required>
                </div>
            <?php endif; ?>

            <?php if (!empty($lic_back)): ?>
                <div class="image-box">
                    <img src="admin/uploads/<?php echo htmlspecialchars($lic_back); ?>" id="preview-lic-back" alt="License Back">
                    <input type="file" id="license-back" name="license-back" accept="image/*" onchange="previewImage(event, 'preview-lic-back')">
                    <button type="button" class="ch-btn" onclick="triggerFileInput('license-back')">Change</button>
                </div>
            <?php else: ?>
                <div class="upload-container">
                    <input type="file" id="license-back" name="license-back" accept="image/*" required>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit"><?php echo $verification_exists ? 'Update' : 'Submit'; ?></button>
    </form>
</div>

<script>
    function triggerFileInput(inputId) {
        document.getElementById(inputId).click(); // Trigger the file input
    }

    function previewImage(event, previewId) {
        const reader = new FileReader();
        reader.onload = function () {
            const output = document.getElementById(previewId);
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    const phoneInput = document.getElementById('phone');
    const phoneError = document.getElementById('phone-error');

    phoneInput.addEventListener('keyup', () => {
        const phoneValue = phoneInput.value;
        if (phoneValue.length !== 10) {
            phoneError.textContent = 'Phone number must contain exactly 10 numeric digits.';
        } else {
            phoneError.textContent = '';
        }
    });
</script>
</body>
</html>