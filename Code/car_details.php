<?php
session_start();
include './php/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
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
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$verification = $result->fetch_assoc();

if ($verification['status'] !== 'accepted') { 
    header("Location: ./verify_account_renter.php"); 
    exit();
}

if (isset($_GET['car_id'])) {
    $car_id = $_GET['car_id'];

    // Fetch car details
    $stmt = $conn->prepare("SELECT * FROM cars WHERE car_id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $car_result = $stmt->get_result();
    $car = $car_result->fetch_assoc();
    $stmt->close();

    // Fetch car images
    $images_stmt = $conn->prepare("SELECT image_path FROM car_images WHERE car_id = ?");
    $images_stmt->bind_param("i", $car_id);
    $images_stmt->execute();
    $images_result = $images_stmt->get_result();
    $images = $images_result->fetch_all(MYSQLI_ASSOC);
    $images_stmt->close();

    // Fetch existing bookings to determine availability
    $stmt = $conn->prepare("
        SELECT pickup_date, dropoff_date 
        FROM booking_requests 
        WHERE car_id = ? 
        AND status IN ('approved', 'pending')
    ");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $bookings_result = $stmt->get_result();
    $existing_bookings = $bookings_result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Handle car status update (existing code remains unchanged)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($car['car_name']); ?> Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <style>
        .slider {
            position: relative;
            max-width: 100%;
            margin: auto;
            overflow: hidden;
        }

        .slide {
            display: none;
        }

        .slide img {
            width: 100%;
        }

        button.prev, button.next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
        }

        button.prev {
            left: 0;
        }

        button.next {
            right: 0;
        }

        .car-details-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-top: 0;
        }

        p {
            margin: 10px 0;
        }

        /* Image Slider Styles */
        .slider {
            position: relative;
            max-width: 100%;
            margin: auto;
            overflow: hidden;
        }

        .slide {
            display: none;
        }

        .slide img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        button.prev,
        button.next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 10px 15px;
            font-size: 24px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button.prev:hover,
        button.next:hover {
            background-color: rgba(0, 0, 0, 0.8);
        }

        button.prev {
            left: 10px;
        }

        button.next {
            right: 10px;
        }

        /* Booking Form Styles */
        form {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        form label {
            font-weight: bold;
            margin-right: 10px;
        }

        form input[type="date"],
        form textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
            margin-right: 10px;
            margin-bottom: 10px;
            max-width: 300px;
        }

        form button[type="button"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button[type="button"]:hover {
            background-color: #45a049;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.25);
            z-index: 1000;
            width: 300px;
        }

        .modal-content {
            text-align: center;
        }

        button#close-modal {
            margin-top: 10px;
        }
        .flatpickr-calendar {
            font-family: inherit;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .flatpickr-day.disabled, .flatpickr-day.disabled:hover {
            color: #ccc;
            background: #f7f7f7;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="car-details-container">
        <h1><?php echo htmlspecialchars($car['car_name']); ?></h1>

        <!-- Image Slider -->
        <div class="slider">
            <?php foreach ($images as $index => $image): ?>
                <div class="slide">
                    <img src="<?php echo htmlspecialchars($image['image_path']); ?>" alt="Car Image <?php echo $index + 1; ?>">
                </div>
            <?php endforeach; ?>
            <button class="prev">&#10094;</button>
            <button class="next">&#10095;</button>
        </div>

        <p><strong>Description:</strong> <?php echo htmlspecialchars($car['car_description']); ?></p>
        <p><strong>Fuel Type:</strong> <?php echo htmlspecialchars($car['fuel_type']); ?></p>
        <p><strong>Seating Capacity:</strong> <?php echo $car['seating_capacity']; ?></p>
        <p><strong>Price Per Day:</strong> Rs.<?php echo $car['price_per_day']; ?></p>
        <p><strong>Pick-up / Drop-off Location:</strong> <?php echo htmlspecialchars($car['drop_off_location']); ?></p>

        <form id="booking-form" action="process_booking.php" method="post">
            <input type="hidden" name="car_id" value="<?php echo $car_id; ?>">
            <input type="hidden" name="price_per_day" value="<?php echo $car['price_per_day']; ?>">

            <label for="pickup-date">Pick Up Date:</label>
            <input type="text" id="pickup-date" name="pickup_date" required readonly>
            
            <label for="dropoff-date">Drop Off Date:</label>
            <input type="text" id="dropoff-date" name="dropoff_date" required readonly>
            
            <label for="description">Description</label>
            <textarea id="description" name="car_description" required></textarea>
            
            <button type="button" id="book-now">Book Now</button>
        </form>
    </div>

<!-- Payment Modal -->
<div class="modal" id="payment-modal">
    <div class="modal-content">
        <h2>Payment</h2>
        <p>Total Amount: Rs.<span id="total-amount"></span></p>
        <button id="pay-now">Pay Now</button>
        <button id="close-modal">Close</button>
    </div>
</div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const pricePerDay = <?php echo $car['price_per_day']; ?>;
        const existingBookings = <?php echo json_encode($existing_bookings); ?>;
        const modal = document.getElementById('payment-modal');
        const pickupInput = document.getElementById('pickup-date');
        const dropoffInput = document.getElementById('dropoff-date');

        // Convert bookings to Flatpickr disable format
        const disabledRanges = existingBookings.map(booking => ({
            from: booking.pickup_date,
            to: booking.dropoff_date
        }));

        // Flatpickr configuration
        const commonConfig = {
            minDate: "today",
            maxDate: "<?php echo $car['availability_end_date'] ?? null; ?>",
            disable: disabledRanges,
            dateFormat: "Y-m-d",
            locale: {
                firstDayOfWeek: 1 // Monday
            }
        };

        // Initialize pickers
        const pickupPicker = flatpickr("#pickup-date", {
            ...commonConfig,
            onClose: function(selectedDates) {
                dropoffPicker.set('minDate', selectedDates[0]);
            }
        });

        const dropoffPicker = flatpickr("#dropoff-date", {
            ...commonConfig,
            minDate: "today"
        });

        // Slider navigation
        let currentIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const totalSlides = slides.length;

        document.querySelector('.next').addEventListener('click', () => {
            slides[currentIndex].style.display = 'none';
            currentIndex = (currentIndex + 1) % totalSlides;
            slides[currentIndex].style.display = 'block';
        });

        document.querySelector('.prev').addEventListener('click', () => {
            slides[currentIndex].style.display = 'none';
            currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            slides[currentIndex].style.display = 'block';
        });

        // Initialize slider
        slides.forEach((slide, index) => {
            slide.style.display = index === 0 ? 'block' : 'none';
        });

        document.getElementById('book-now').addEventListener('click', async () => {
            const pickupDate = new Date(pickupInput.value);
            const dropoffDate = new Date(dropoffInput.value);

            // Check against existing bookings
            const isOverlap = existingBookings.some(booking => {
                const existingStart = new Date(booking.pickup_date);
                const existingEnd = new Date(booking.dropoff_date);
                return pickupDate < existingEnd && dropoffDate > existingStart;
            });

            if (isOverlap) {
                alert('Selected dates conflict with existing bookings. Please choose different dates.');
                return;
            }

            // Proceed to payment modal if no overlap
            let days = (dropoffDate - pickupDate) / (86400000);
            if (days === 0) {
                days = 1; // If the same day is selected, count it as one day
            }
            const totalAmount = days * pricePerDay;
            document.getElementById('total-amount').textContent = totalAmount.toFixed(2);
            modal.style.display = 'block';
        });

        // Handle payment
        document.getElementById('pay-now').addEventListener('click', () => {
            const totalAmount = document.getElementById('total-amount').innerText;
            const bookingForm = document.getElementById('booking-form');
            const formData = new FormData(bookingForm);

            formData.append('total_amount', totalAmount);

            console.log('Submitting booking form...');
            fetch('process_booking.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text()) // Change to text to log the full response
            .then(data => {
                console.log('Booking response:', data);
                try {
                    const jsonData = JSON.parse(data);
                    if (jsonData.success) {
                        formData.append('booking_id', jsonData.booking_id);
                        alert('Submitting payment form...');
                        return fetch('process_payment.php', {
                            method: 'POST',
                            body: formData
                        });
                    } else {
                        throw new Error(jsonData.error);
                    }
                } catch (error) {
                    throw new Error('Invalid JSON response: ' + data);
                }
            })
            .then(response => response.text())
            .then(data => {
                console.log('Payment response:', data);
                alert('Payment successful');
                alert('Your Booking Has Been successful');
                modal.style.display = 'none';
                window.location.href = `bill.php?booking_id=${formData.get('booking_id')}`;
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred: ' + error.message);
            });
        });

        // Close modal
        document.getElementById('close-modal').addEventListener('click', () => {
            modal.style.display = 'none';
        });
    });
    </script>
</body>
</html>