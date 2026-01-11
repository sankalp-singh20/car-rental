<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Car Rental Company</title>
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="car_card.css">

  <style>

/* Slideshow container */
.slideshow-container {
  max-width: 1800px;
  position: relative;
  margin: auto;
  z-index: -1;
}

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
    <h1 style="color:black;font-size:50px">Get Your Car Rented</h1>
    
    <p style="color:white;">Rent Your Ride – Easy, Quick, and Profitable!</p>
    <a href="./rent_your_car.php" class="cta-btn">Rent Your Car</a>
  </section>
 
</head>
<body>

<div class="slideshow-container">

<div class="mySlides fade">
  <img src="./images/image_lessor.jpg" style="width:100% ;height:500px">
</div>

</div>
<br>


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
