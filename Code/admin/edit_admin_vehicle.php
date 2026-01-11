<?php
session_start();
include '../php/db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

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
    WHERE c.car_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $car_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Car not found.");
}

$car = $result->fetch_assoc();
$current_images = explode(',', $car['images']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update car details
    $car_name = $_POST['car_name'];
    $registration_number = $_POST['registration_number'];
    $price_per_day = $_POST['price_per_day'];

    $update_query = "
        UPDATE cars 
        SET car_name = ?, registration_number = ?, price_per_day = ?, status = 'Pending' 
        WHERE car_id = ?
    ";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssii", $car_name, $registration_number, $price_per_day, $car_id);
    $stmt->execute();

    // Handle image uploads
    if (isset($_FILES['images'])) {
        $new_images = $_FILES['images'];

        // Process each image input
        foreach ($new_images['tmp_name'] as $index => $tmp_name) {
            if (!empty($tmp_name)) {
                // Delete the old image if a new one is uploaded
                if (isset($current_images[$index]) && file_exists(__DIR__ . '/./uploads/' . basename($current_images[$index]))) {
                    unlink(__DIR__ . '/./uploads/' . basename($current_images[$index]));

                    // Delete the old image path from the database
                    $delete_image_query = "DELETE FROM car_images WHERE car_id = ? AND image_path = ?";
                    $stmt = $conn->prepare($delete_image_query);
                    $stmt->bind_param("is", $car_id, $current_images[$index]);
                    if ($stmt->execute()) {
                        echo "<script>console.log('Old image path deleted from database: " . htmlspecialchars($current_images[$index]) . "');</script>";
                    } else {
                        echo "<script>console.log('Error deleting old image path from database: " . $stmt->error . "');</script>";
                    }
                }

                // Insert the new image
                $image_name = basename($new_images['name'][$index]);
                $image_path = "./admin/uploads/" . $image_name;

                if (move_uploaded_file($tmp_name, __DIR__ . '/./uploads/' . $image_name)) {
                    // Insert the new image path into the database
                    $insert_image_query = "
                        INSERT INTO car_images (car_id, image_path) VALUES (?, ?)
                        ON DUPLICATE KEY UPDATE image_path = VALUES(image_path)
                    ";
                    $stmt = $conn->prepare($insert_image_query);
                    $stmt->bind_param("is", $car_id, $image_path);

                    if ($stmt->execute()) {
                        echo "<script>console.log('New image path added to database: " . htmlspecialchars($image_path) . "');</script>";
                    } else {
                        echo "<script>console.log('Error adding new image path to database: " . $stmt->error . "');</script>";
                    }
                } else {
                    echo "<script>console.log('Error uploading file: " . htmlspecialchars($image_name) . "');</script>";
                }
            }
        }
    }

    header("Location: admin_vehicle.php?success=Car updated successfully.");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Car - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .form-container { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label { display: block; margin: 10px 0 5px; }
        input, select { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #45a049; }
        .image-container { display: flex; gap: 20px; flex-wrap: wrap; }
        .image-box img { width: 100px; height: 100px; object-fit: cover; border: 2px solid #0077cc; border-radius: 8px; }
        .image-box button { margin-top: 10px; padding: 5px 10px; background-color: #0077cc; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .image-box input[type="file"] { display: none; }
    </style>
</head>
<body>
<div class="form-container">
    <h1>Edit Car</h1>
    <form action="edit_admin_vehicle.php?car_id=<?php echo $car_id; ?>" method="post" enctype="multipart/form-data">
        <label for="car-name">Car Name/Model</label>
        <input type="text" id="car-name" name="car_name" value="<?php echo htmlspecialchars($car['car_name']); ?>" required>

        <label for="reg-number">Registration Number</label>
        <input type="text" id="reg-number" name="registration_number" value="<?php echo htmlspecialchars($car['registration_number']); ?>" required>

        <label for="price-per-day">Price Per Day</label>
        <input type="number" id="price-per-day" name="price_per_day" value="<?php echo $car['price_per_day']; ?>" required>

        <div class="image-container">
            <?php foreach ($current_images as $index => $image_path): ?>
                <?php $display_image_path = str_replace('./admin/uploads', './uploads', $image_path); ?>
                <div class="image-box">
                    <img src="<?php echo htmlspecialchars($display_image_path); ?>" id="preview-<?php echo $index; ?>" alt="Car Image">
                    <input type="file" id="image-<?php echo $index; ?>" name="images[<?php echo $index; ?>]" accept="image/*" onchange="previewImage(event, 'preview-<?php echo $index; ?>');">
                    <button type="button" onclick="triggerFileInput('image-<?php echo $index; ?>')">Change</button>
                </div>
            <?php endforeach; ?>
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
</script>
</body>
</html>