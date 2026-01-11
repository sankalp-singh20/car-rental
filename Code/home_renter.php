<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Car Rental Company</title>
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="car_card.css">

  <style>
    /* about us */

    .about-us {
      display: flex;
      align-items: center;
      height: 100vh;
      width: 100%;
      padding: 90px 0;
      background: #fff;
    }
    .pic {
      height: 425px;
      width: 500px;
      border-radius: 12px;
      margin-right : 55px;
    }
    .about {
      width: 1130px;
      max-width: 85%;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-around;
    }
    .text {
      width: 540px;
    }
    .text h2 {
      color: #333;
      font-size: 90px;
      font-weight: 600;
      margin-bottom: 10px;
    }
    .text h5 {
      color: #333;
      font-size: 22px;
      font-weight: 500;
      margin-bottom: 20px;
    }
    span {
      color: #4070f4;
    }
    .text p {
      color: #333;
      font-size: 18px;
      line-height: 25px;
      letter-spacing: 1px;
    }
    .data {
      margin-top: 30px;
    }
    .hire {
      font-size: 18px;
      background: #4070f4;
      color: #fff;
      text-decoration: none;
      border: none;
      padding: 12px 25px;
      border-radius: 6px;
      transition: 0.5s;
    }
    .hire:hover {
      background: #000;
    }

    /* Car card */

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
      margin-top : 10px;
    }

    .car-details .car-name {
      font-weight: bold;
      text-align:center;
      margin-bottom:10px;
      margin-top:-2px;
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
    .social-media{
  margin-top:10px;
}
.connect{
  margin-top:5px;
}
  </style>
</head>
<body>
<?php
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'renter') {
        include './parts/nav_renter.php';
    } elseif ($_SESSION['role'] == 'lessor') {
        include './parts/nav_lessor.php';
    }
} else {
    // Default to guest navigation if no role is set
    include './parts/nav.php';
}
?>
  
  <section class="hero">
    <h1 style="color:black;font-size:50px">Find Your Perfect Ride</h1>
    
    <p style="color:black;">Fast, reliable, and affordable car rentals at your fingertips.</p>
    <a href="./rent_a_car.php" class="cta-btn" style="background-color:black">Explore Cars</a>
  </section>
  <?php include "./parts/slideshow.php";?>

  <!-- about us -->

  <section class="about-us">
      <div class="about">
        <img src="./images/aboutus_car.png" class="pic" />
        <div class="text">
          <h2>About Us</h2>
          <p>At our car rental service, we make it simple and convenient for you to find the perfect 
            vehicle for your needs. Whether you're planning a road trip, need a car for business travel, 
            or just want the freedom of your own wheels, we've got you covered. Plus, if you have a car
             you'd like to list for rent, we make that easy too. List your vehicle and start earning extra income today.</p>
          <div class="data">
            <a href="#" class="hire">Contact Us</a>
          </div>
        </div>
      </div>
    </section>
  
  <!-- Available Cars Preview -->
  <section id="cars" class="cars-preview">
    <h2>Featured Cars</h2>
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
        echo "<div class='car-card'>";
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
        
        // Display availability dates based on last dropoff date
        if (!empty($car['last_dropoff_date'])) {
            echo "<p><strong>Available From:</strong> " . $car['last_dropoff_date'] . "</p>";
        } else {
            echo "<p><strong>Available From:</strong> " . $car['availability_start_date'] . "</p>";
        }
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
    
  <div>
    <a href="./rent_a_car.php" class="cta-btn">Explore Cars</a>
  </div>
  </section>

  <!-- Footer Section -->
  <footer>
    <p>&copy; 2024 Car Rental Co. All rights reserved.</p>
    <h4 class="connect">Connect With Us</h4>
    <div class="social-media">
      <a href="#"><img src="./images/facebook-icon.png" alt="Facebook"></a>
      <a href="#"><img src="./images/instagram-icon.png" alt="Instagram"></a>
      <a href="#"><img src="./images/twitter-icon.png" alt="Twitter"></a>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>