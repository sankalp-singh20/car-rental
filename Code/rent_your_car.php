<?php
session_start();
include './php/db_connect.php';

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'lessor') {
        include "./parts/nav_lessor.php";
    } elseif ($_SESSION['role'] == 'renter') {
        include "./parts/nav_renter.php";
    }
}

// Check if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    header("Location: ./parts/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch user verification status
if ($role == 'renter') {
    $query = "SELECT status FROM verification_requests WHERE renter_id = ?";
} else {
    $query = "SELECT status FROM verification_requests WHERE lessor_id = ?";
}

$stmt = $conn->prepare($query);
if ($stmt === false) {
    die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$verification = $result->fetch_assoc();

if ($verification['status'] !== 'accepted') {
    echo "<script>alert('Your account is not verified. Please wait for admin approval.');</script>";
    header("Location: ./verify_account_lessor.php"); // Redirect to a relevant page
    exit();
}

// Fetch user details from the appropriate table
if ($role == 'renter') {
    $query = "SELECT 
                renters.fullname, 
                renters.email, 
                verification_requests.address, 
                verification_requests.phone 
              FROM 
                renters 
              INNER JOIN 
                verification_requests 
              ON 
                renters.renter_id = verification_requests.renter_id 
              WHERE 
                renters.renter_id = ?";
} else {
    $query = "SELECT 
                lessors.fullname, 
                lessors.email, 
                verification_requests.address, 
                verification_requests.phone 
              FROM 
                lessors 
              INNER JOIN 
                verification_requests 
              ON 
                lessors.lessor_id = verification_requests.lessor_id 
              WHERE 
                lessors.lessor_id = ?";
}

$stmt = $conn->prepare($query);
if ($stmt === false) {
    die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Execute failed: " . $stmt->error); // Debugging output for execution errors
}

$user_data = $result->fetch_assoc(); // Fetching user data
$stmt->close();

$car_listing_success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include './php/db_connect.php'; // Connect to your database

    $lessor_id = $_SESSION['user_id']; // Assumes user is logged in
    $car_name = $_POST['car_name'];
    $fuel_type = $_POST['fuel_type'];
    $seating_capacity = $_POST['seating_capacity'];
    $registration_number = $_POST['registration_number'];
    $availability_start = $_POST['availability_start'];
    $availability_end = $_POST['availability_end'];
    $price_per_day = $_POST['price-per-day'];
    $drop_off_location = $_POST['drop_off_location'];
    $car_description = $_POST['car_description'];

    // Check if registration number is unique
    $stmt = $conn->prepare("SELECT COUNT(*) FROM cars WHERE registration_number = ?");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error); // Debugging output for SQL errors
    }
    $stmt->bind_param("s", $registration_number);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        echo "<script>alert('Error: Registration number already exists.');</script>";
        exit();
    }

    // Check if duration is valid (server-side validation)
    $startDate = strtotime($availability_start);
    $endDate = strtotime($availability_end);
    $duration = ($endDate - $startDate) / (60 * 60 * 24);

    if ($duration < 7) {
        echo "<script>alert('Error: Availability must be at least 7 days.');</script>";
        exit();
    }

    // Insert car data
    $stmt = $conn->prepare("INSERT INTO cars (lessor_id, car_name, fuel_type, seating_capacity, registration_number, price_per_day, drop_off_location, car_description, availability_start_date, availability_end_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("issisissss", $lessor_id, $car_name, $fuel_type, $seating_capacity, $registration_number, $price_per_day, $drop_off_location, $car_description, $availability_start, $availability_end);
    $stmt->execute();
    $car_id = $stmt->insert_id;
    $stmt->close();

    // Upload images
    foreach ($_FILES['image']['tmp_name'] as $index => $tmp_name) {
        $image_name = $_FILES['image']['name'][$index];
        $image_path = "admin/uploads/" . basename($image_name);
        move_uploaded_file($tmp_name, $image_path);

        // Insert image path into database
        $stmt = $conn->prepare("INSERT INTO car_images (car_id, image_path) VALUES (?, ?)");
        $stmt->bind_param("is", $car_id, $image_path);
        $stmt->execute();
        $stmt->close();
    }

    // Upload proof of ownership documents
    foreach ($_FILES['document']['tmp_name'] as $index => $tmp_name) {
        $document_name = $_FILES['document']['name'][$index];
        $document_path = "admin/uploads/proof/" . basename($document_name);
        move_uploaded_file($tmp_name, $document_path);

        // Insert document path into database
        $stmt = $conn->prepare("INSERT INTO car_documents (car_id, document_path) VALUES (?, ?)");
        $stmt->bind_param("is", $car_id, $document_path);
        $stmt->execute();
        $stmt->close();
    }

    $car_listing_success = true;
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

.error-message {
    color: red;
    font-size: 14px;
    margin-top: -10px;
    margin-bottom: 10px;
}
</style>

<div class="form-container">
        <h1>Rent Your Car</h1>
        <form id="rent-car-form" action="#" method="post" enctype="multipart/form-data">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user_data['fullname']); ?>" readonly>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" readonly>

            <label for="address">Address</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user_data['address']); ?>" readonly>

            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user_data['phone']); ?>" readonly>

            <h3>Car Info:</h3>
            <label for="car-name">Car - Name/Model</label>
            <input type="text" id="car-name" name="car_name" required>
            <div id="car-name-error" class="error-message"></div>

            <div class="two-fields">
                <div>
                    <label for="fuel">Fuel Type</label>
                    <select id="fuel" name="fuel_type" required>
                        <option value="EV">EV</option>
                        <option value="Petrol">Petrol</option>
                        <option value="Diesel">Diesel</option>
                    </select>
                    <div id="fuel-error" class="error-message"></div>
                </div>
                <div>
                    <label for="seating">Seating Capacity</label>
                    <input type="number" id="seating" name="seating_capacity" min="1" max="20" required>
                    <div id="seating-error" class="error-message"></div>
                </div>
            </div>

            <label for="reg-number">Registration Number</label>
            <input type="text" id="reg-number" name="registration_number" required>
            <div id="reg-number-error" class="error-message"></div>

            <h3>Availability</h3>
            <label for="availability-start">Start Date</label>
            <input type="date" id="availability-start" name="availability_start" min="<?php echo date('Y-m-d'); ?>" required>
            <div id="availability-start-error" class="error-message"></div>

            <label for="availability-end">End Date</label>
            <input type="date" id="availability-end" name="availability_end" required disabled>
            <div id="availability-end-error" class="error-message"></div>

            <h3>Proof Of Ownership ( Blue Book/ Bill Book )</h3>
            <div class="multiple-fields">
                <input type="file" name="document[]" required>
                <input type="file" name="document[]" required>
            </div>
            <div id="document-error" class="error-message"></div>

            <h3>Car Images</h3>
            <div class="multiple-fields">
                <input type="file" name="image[]" required>
                <input type="file" name="image[]" required>
                <input type="file" name="image[]" required>
                <input type="file" name="image[]" required>
                <input type="file" name="image[]" required>
            </div>
            <div id="image-error" class="error-message"></div>

            <label for="price-per-day">Price Per Day</label>
            <input type="number" id="price-per-day" name="price-per-day" min="1" required>
            <div id="price-per-day-error" class="error-message"></div>

            <label>Drop-off Location:</label>
            <input type="text" id="drop-off-location" name="drop_off_location" placeholder="eg: city,District" required>
            <div id="drop-off-location-error" class="error-message"></div>

            <label for="description">Car Description</label>
            <textarea id="description" name="car_description" rows="4" required></textarea>
            <div id="description-error" class="error-message"></div>

            <button type="submit">Submit</button>
        </form>
    </div>
    <script>
    const form = document.getElementById('rent-car-form');
    const startInput = document.getElementById('availability-start');
    const endInput = document.getElementById('availability-end');
    const availabilityEndError = document.getElementById('availability-end-error');
    const seatingInput = document.getElementById('seating');
    const pricePerDayInput = document.getElementById('price-per-day');

    startInput.addEventListener('change', () => {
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

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const startDate = new Date(startInput.value);
        const endDate = new Date(endInput.value);

        if (!startInput.value) {
            alert('Please select a start date.');
            return;
        }

        if (!endInput.value) {
            alert('Please select an end date.');
            return;
        }

        if (endDate < startDate) {
            alert('End date cannot be earlier than start date.');
            return;
        }

        const duration = (endDate - startDate) / (1000 * 60 * 60 * 24);
        if (duration < 7) {
            alert('Availability must be at least 7 days.');
            return;
        }

        const formData = new FormData(form);
        try {
            const response = await fetch('validate_rent_car.php', {
                method: 'POST',
                body: formData
            });

            const responseText = await response.text();
            try {
                const data = JSON.parse(responseText);

                if (data.success) {
                    alert('Car listing submitted for approval!');
                    window.location.href = 'home_lessor.php';
                } else {
                    alert(data.errors.join("\n"));
                }
            } catch (error) {
                console.error('Error parsing JSON:', error);
                console.error('Response text:', responseText);
                alert('An error occurred while processing your request. Please try again.');
                // Log the full HTML response to the console
                console.log('Full HTML response:', responseText);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred: ' + error.message);
        }
    });

    <?php if ($car_listing_success): ?>
        alert('Car listing submitted for approval!');
    <?php endif; ?>
</script>
</body>
</html>