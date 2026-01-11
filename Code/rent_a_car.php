<?php
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'lessor') {
        include "./parts/nav_lessor.php";
    } elseif ($_SESSION['role'] == 'renter') {
        include "./parts/nav_renter.php";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="car_card.css">
<style>
    /* Reset styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    .car-card {
        width: 250px;
        background-color: #f8f8f8;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        text-align: center;
        margin: 10px;
        display: inline-block;
    }

    .image-placeholder {
        background-color: #ccc;
        height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .image-placeholder img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .car-details {
        padding: 10px;
        text-align: left;
    }

    .car-details p {
        margin-top: 10px;
    }

    .car-details .car-name {
        font-weight: bold;
        text-align: center;
        margin-bottom: 10px;
        margin-top: -2px;
    }

    .read-more {
        width: 100%;
        padding: 10px;
        background-color: #777;
        color: #fff;
        border: none;
        cursor: pointer;
        font-weight: bold;
    }

    .search-container {
        text-align: center;
        margin: 20px 0;
    }

    .search-container input[type="text"] {
        padding: 10px;
        width: 300px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .search-container button {
        padding: 10px 20px;
        border: none;
        background-color: #4CAF50;
        color: white;
        border-radius: 5px;
        cursor: pointer;
    }

    .search-container button:hover {
        background-color: #45a049;
    }
</style>
</head>
<body>
<h2 style="text-align:center; font-size:40px;margin-top:15px;">Available Cars</h2>

<div class="search-container">
    <input type="text" id="search-input" placeholder="Search by car name or fuel type">
</div>

<div id="car-list">
<?php
include './php/db_connect.php';

$query = "
    SELECT c.*, 
           (SELECT MAX(br.dropoff_date) 
            FROM booking_requests br 
            WHERE br.car_id = c.car_id 
              AND br.status IN ('approved', 'pending')) AS last_dropoff_date
    FROM cars c 
    WHERE c.status = 'approved' 
      AND (c.availability_end_date IS NULL OR c.availability_end_date >= CURDATE())
      AND (
          c.car_id NOT IN (SELECT car_id FROM booking_requests WHERE status IN ('approved', 'pending'))
          OR c.availability_end_date > (
              SELECT MAX(br.dropoff_date) 
              FROM booking_requests br 
              WHERE br.car_id = c.car_id 
                AND br.status IN ('approved', 'pending')
          )
      )
";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($car = $result->fetch_assoc()) {
        echo "<div class='car-card' data-name='" . strtolower($car['car_name']) . "' data-fuel='" . strtolower($car['fuel_type']) . "'>";
        echo "<div class='image-placeholder'>";
        
        // Fetch images for the car
        $car_id = $car['car_id'];
        $images_result = $conn->query("SELECT image_path FROM car_images WHERE car_id = $car_id");
        if ($image = $images_result->fetch_assoc()) {
            echo "<img src='" . $image['image_path'] . "' alt='Car Image'>";
        } else {
            echo "<span>CAR IMAGES</span>";
        }

        echo "</div>";
        echo "<div class='car-details'>";
        echo "<h2 class='car-name'>" . $car['car_name'] . "</h2>";
        echo "<p><strong>Fuel Type:</strong> " . $car['fuel_type'] . "</p>";
        echo "<p><strong>Seating Capacity:</strong> " . $car['seating_capacity'] . "</p>";
        echo "<p><strong>Available From:</strong> " . $car['availability_start_date'] . "</p>";
        echo "<p><strong>Available To:</strong> " . $car['availability_end_date'] . "</p>";
        echo "<p><strong>Price Per Day:</strong> Rs." . $car['price_per_day'] . "</p>";

        echo "</div>";
        if (isset($_SESSION['username'])) {
            echo "<a href='./car_details.php?car_id=" . $car['car_id'] . "'><button class='read-more'>Read More</button></a>";
        } else {
            echo "<a href='./parts/login.php?role=renter'><button class='read-more'>Read More</button></a>";
        }
        echo "</div>";
    }
} else {
    echo "<p>No cars available at the moment.</p>";
}
?>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById('search-input');
    const carCards = document.querySelectorAll('.car-card');

    searchInput.addEventListener('input', () => {
        const searchQuery = searchInput.value.toLowerCase();

        carCards.forEach(card => {
            const carName = card.getAttribute('data-name');
            const fuelType = card.getAttribute('data-fuel');

            if (carName.includes(searchQuery) || fuelType.includes(searchQuery)) {
                card.style.display = 'inline-block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});
</script>
</body>
</html>