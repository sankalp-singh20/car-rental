<?php
session_start();
include './php/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if car_id is provided
if (!isset($_GET['car_id'])) {
    die("Car ID is required.");
}

$car_id = $_GET['car_id'];

// Fetch existing car details
$query = "
    SELECT c.*, GROUP_CONCAT(ci.image_path SEPARATOR ',') AS images
    FROM cars c
    LEFT JOIN car_images ci ON c.car_id = ci.car_id
    WHERE c.car_id = ? AND c.lessor_id = ?
";
$stmt = $conn->prepare($query);
if ($stmt === false) {
    die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
}
$stmt->bind_param("ii", $car_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Car not found or access denied.");
}

$car = $result->fetch_assoc();
$current_images = explode(',', $car['images']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update car details first
    $car_name = $_POST['car_name'];
    $fuel_type = $_POST['fuel_type'];
    $seating_capacity = $_POST['seating_capacity'];
    $registration_number = $_POST['registration_number'];
    $availability_start = $_POST['availability_start'];
    $availability_end = $_POST['availability_end'];
    $price_per_day = $_POST['price_per_day'];
    $drop_off_location = $_POST['drop_off_location'];
    $car_description = $_POST['car_description'];

    // Update car details in the database
    $update_query = "
        UPDATE cars 
        SET car_name = ?, fuel_type = ?, seating_capacity = ?, registration_number = ?, 
            price_per_day = ?, drop_off_location = ?, car_description = ?, 
            availability_start_date = ?, availability_end_date = ?, status = 'Pending' 
        WHERE car_id = ? AND lessor_id = ?
    ";
    $stmt = $conn->prepare($update_query);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
    }
    $stmt->bind_param(
        "ssisissssii",
        $car_name, $fuel_type, $seating_capacity, $registration_number,
        $price_per_day, $drop_off_location, $car_description,
        $availability_start, $availability_end, $car_id, $user_id
    );
    $stmt->execute();

    // Handle image uploads
    $new_images = $_FILES['images'];
    foreach ($new_images['tmp_name'] as $index => $tmp_name) {
        if (!empty($tmp_name)) {
            $image_name = basename($new_images['name'][$index]);
            $image_path = "admin/uploads/" . $image_name;

            // Move uploaded file to the uploads folder
            if (move_uploaded_file($tmp_name, $image_path)) {
                // Fetch the current image path for the specific slot
                $fetch_current_image_query = "
                    SELECT image_path FROM car_images 
                    WHERE car_id = ? AND image_id = ?
                ";
                $stmt = $conn->prepare($fetch_current_image_query);
                $image_id = $index + 1; // Image slot (index starts from 0)
                $stmt->bind_param("ii", $car_id, $image_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $current_image_path = $result->fetch_assoc()['image_path'];

                // Delete the old image file from the server, if it exists
                if (!empty($current_image_path) && file_exists($current_image_path)) {
                    unlink($current_image_path);
                }

                // Update the image path in the database
                $update_image_query = "
                    INSERT INTO car_images (car_id, image_id, image_path) VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE image_path = VALUES(image_path)
                ";
                $stmt->prepare($update_image_query);
                $stmt->bind_param("iis", $car_id, $image_id, $image_path);
                $stmt->execute();
            } else {
                echo "Error uploading file: " . htmlspecialchars($image_name) . "<br>";
            }
        }
    }

    // Handle image deletions (if any)
    if (!empty($_POST['delete_images'])) {
        foreach ($_POST['delete_images'] as $image_path) {
            // Delete image file from the server
            if (file_exists($image_path)) {
                unlink($image_path);
            }

            // Delete image entry from the database
            $delete_image_query = "DELETE FROM car_images WHERE car_id = ? AND image_path = ?";
            $stmt = $conn->prepare($delete_image_query);
            $stmt->bind_param("is", $car_id, $image_path);
            $stmt->execute();
        }
    }

    // Redirect back to user's cars page with a success message
    echo "Car details updated successfully. Awaiting admin approval.";
    header("Location: user_cars.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Car</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .form-container { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label { display: block; margin: 10px 0 5px; }
        input, textarea, select { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #45a049; }
        .current-images img { width: 100px; margin-right: 5px; }
        .image-container { display: flex; gap: 20px; flex-wrap: wrap; }
        .image-box { text-align: center; }
        .image-box img { width: 100px; height: 100px; object-fit: cover; border: 2px solid #0077cc; border-radius: 8px; }
        .image-box button { margin-top: 10px; padding: 5px 10px; background-color: #0077cc; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .image-box button:hover { background-color: #005fa3; }
        input[type="file"] { display: none; }
        .error-message { color: red; font-size: 14px; margin-top: -10px; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="form-container">
    <h1>Edit Car</h1>
    <form action="edit_car.php?car_id=<?php echo $car_id; ?>" method="post" enctype="multipart/form-data">
        <!-- Car Details -->
        <label for="car-name">Car Name/Model</label>
        <input type="text" id="car-name" name="car_name" value="<?php echo htmlspecialchars($car['car_name']); ?>" required>

        <label for="fuel">Fuel Type</label>
        <select id="fuel" name="fuel_type" required>
            <option value="EV" <?php if ($car['fuel_type'] === 'EV') echo 'selected'; ?>>EV</option>
            <option value="Petrol" <?php if ($car['fuel_type'] === 'Petrol') echo 'selected'; ?>>Petrol</option>
            <option value="Diesel" <?php if ($car['fuel_type'] === 'Diesel') echo 'selected'; ?>>Diesel</option>
        </select>

        <label for="seating">Seating Capacity</label>
        <input type="number" id="seating" name="seating_capacity" value="<?php echo $car['seating_capacity']; ?>" min="1" required>

        <label for="reg-number">Registration Number</label>
        <input type="text" id="reg-number" name="registration_number" value="<?php echo htmlspecialchars($car['registration_number']); ?>" required>

        <label for="availability-start">Availability Start Date</label>
        <input type="date" id="availability-start" name="availability_start" value="<?php echo $car['availability_start_date']; ?>" required>

        <label for="availability-end">Availability End Date</label>
        <input type="date" id="availability-end" name="availability_end" value="<?php echo $car['availability_end_date']; ?>" required>

        <label for="price-per-day">Price Per Day</label>
        <input type="number" id="price-per-day" name="price_per_day" value="<?php echo $car['price_per_day']; ?>" required>

        <label for="drop-off">Drop-off Location</label>
        <input type="text" id="drop-off" name="drop_off_location" value="<?php echo htmlspecialchars($car['drop_off_location']); ?>" required>

        <label for="description">Car Description</label>
        <textarea id="description" name="car_description" rows="4" required><?php echo htmlspecialchars($car['car_description']); ?></textarea>

        <!-- Image Upload -->
        <div class="image-container">
            <?php
            foreach ($current_images as $index => $image_path) {
                echo "
                <div class='image-box'>
                    <img src='" . htmlspecialchars($image_path) . "' id='preview-$index' alt='Car Image'>
                    <input type='file' id='image-$index' name='images[$index]' accept='image/*' 
                        onchange='previewImage(event, \"preview-$index\"); markImageForDeletion(\"$image_path\")'>
                    <button type='button' onclick='triggerFileInput(\"image-$index\")'>Change</button>
                </div>";
            }
            ?>
        </div>

        <button type="submit">Update</button>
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

    function markImageForDeletion(imagePath) {
        const deleteImagesInput = document.createElement('input');
        deleteImagesInput.type = 'hidden';
        deleteImagesInput.name = 'delete_images[]';
        deleteImagesInput.value = imagePath;
        document.querySelector('form').appendChild(deleteImagesInput);
    }

    const startInput = document.getElementById('availability-start');
    const endInput = document.getElementById('availability-end');
    const seatingInput = document.getElementById('seating');
    const pricePerDayInput = document.getElementById('price-per-day');
    const availabilityEndError = document.createElement('div');
    availabilityEndError.className = 'error-message';
    endInput.parentNode.insertBefore(availabilityEndError, endInput.nextSibling);

    // Set the minimum value for the start date to today's date
    const today = new Date().toISOString().split('T')[0];
    startInput.min = today;

    startInput.addEventListener('change', () => {
        if (startInput.value < today) {
            startInput.value = today;
        }
        endInput.min = startInput.value;
        endInput.disabled = false;
        validateDates();
    });

    endInput.addEventListener('change', validateDates);

    function validateDates() {
        const startDate = new Date(startInput.value);
        const endDate = new Date(endInput.value);

        if (endDate < startDate) {
            availabilityEndError.textContent = 'End date cannot be earlier than start date.';
        } else {
            availabilityEndError.textContent = '';
        }
    }

    seatingInput.addEventListener('keydown', (e) => {
        if (e.key === 'e' || e.key === '-' || e.key === '+' || e.key === '.') {
            e.preventDefault();
        }
    });

    pricePerDayInput.addEventListener('keydown', (e) => {
        if (e.key === 'e' || e.key === '-' || e.key === '+' || e.key === '.') {
            e.preventDefault();
        }
    });
</script>
</body>
</html>