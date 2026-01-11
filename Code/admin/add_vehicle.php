<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include '../php/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Car information
    $car_name = $_POST['car_name'];
    $fuel_type = $_POST['fuel_type'];
    $seating_capacity = $_POST['seating_capacity'];
    $registration_number = $_POST['registration_number'];
    $price_per_day = $_POST['price-per-day'];
    $drop_off_location = $_POST['drop_off_location'];
    $car_description = $_POST['car_description'];

    // Insert car data
    $stmt = $conn->prepare("INSERT INTO cars (user_id, car_name, fuel_type, seating_capacity, registration_number, price_per_day, drop_off_location, car_description, status, added_by) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, 'approved', 'admin')");
    $stmt->bind_param("ssissss", $car_name, $fuel_type, $seating_capacity, $registration_number, $price_per_day, $drop_off_location, $car_description);
    $stmt->execute();

    // Get the generated car_id
    $car_id = $conn->insert_id;

    // Upload images
    $target_dir = "uploads/"; // Relative path within the 'admin' folder
    $upload_dir = "./" . $target_dir; // Absolute path from the 'add_vehicles' file

    foreach ($_FILES['image']['tmp_name'] as $key => $tmp_name) {
        $file_name = basename($_FILES['image']['name'][$key]);
        $target_file = $upload_dir . $file_name;

        if (move_uploaded_file($tmp_name, $target_file)) {
            // Save $relative_path in the database
            $relative_path = "./admin/uploads/" . $file_name; // Relative path from the 'admin' folder
            $sql = "INSERT INTO car_images (car_id, image_path) VALUES ('$car_id', '$relative_path')";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
        } else {
            echo "Failed to upload: " . $file_name;
        }
    }

    echo "<script>
            alert('Car added successfully!');
            window.location.href = 'admin_vehicle.php';
          </script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Your Car</title>
    <link rel="stylesheet" href="rent_your_car.css">
</head>
<body>

<style>
/* Reset styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

/* Form container */
.form-container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

h3 {
    margin-top: 20px;
    margin-bottom: 10px;
    font-weight: normal;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 5px;
    font-weight: bold;
}

input, textarea {
    margin-bottom: 15px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 100%;
}

input[type="file"] {
    padding: 5px;
}

/* Two fields side by side */
.two-fields {
    display: flex;
    justify-content: space-between;
    gap: 10px;
}

.two-fields div {
    width: 48%;
}

/* Multiple file fields */
.multiple-fields {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
}

.multiple-fields input {
    width: calc(50% - 5px);
}

textarea {
    resize: none;
}
select{
    margin-bottom: 15px;
    margin-top: 10px;
    height: 30px;
}
/* Submit button */
button {
    padding: 10px;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background-color: #218838;
}

</style>

<div class="form-container">
        <h1>Add Car</h1>
        <form action="#" method="post" enctype="multipart/form-data">
            <h3>Car Info:</h3>
            <label for="car-name">Car - Name/Model</label>
            <input type="text" id="car-name" name="car_name" required>

            <div class="two-fields">
                <div>
                    <label for="fuel">Fuel Type</label>
                    <select id="fuel" name="fuel_type" required>
                        <option value="EV">EV</option>
                        <option value="Petrol">Petrol</option>
                        <option value="Diesel">Diesel</option>
                    </select>
                </div>
                <div>
                    <label for="seating">Seating Capacity</label>
                    <input type="number" id="seating" name="seating_capacity" min="1" required>
                </div>
            </div>

            <label for="reg-number">Registration Number</label>
            <input type="text" id="reg-number" name="registration_number" required>

            <h3>Car Images</h3>
            <div class="multiple-fields">
                <input type="file" name="image[]" required>
                <input type="file" name="image[]" required>
                <input type="file" name="image[]" required>
                <input type="file" name="image[]" required>
                <input type="file" name="image[]" required>
            </div>

            <label for="price-per-day">Price Per Day</label>
            <input type="number" id="price-per-day" name="price-per-day" min="1" required>

            <label>Car Location:</label>
            <select name="drop_off_location" required>
                <option value="Boudha">Boudha</option>
                <option value="Thamel">Thamel</option>
            </select>

            <label for="description">Car Description</label>
            <textarea id="description" name="car_description" rows="4" required></textarea>

            <button type="submit">Add Car</button>
        </form>
    </div>

    <script>
        const form = document.querySelector('form');
        const startInput = document.getElementById('availability-start');
        const endInput = document.getElementById('availability-end');

        form.addEventListener('submit', (e) => {
            const startDate = new Date(startInput.value);
            const endDate = new Date(endInput.value);
            const duration = (endDate - startDate) / (1000 * 60 * 60 * 24);

            if (duration < 7) {
                e.preventDefault();
                alert('Availability must be at least 7 days.');
            }
        });
    </script>
</body>
</html>