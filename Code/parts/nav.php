<!-- <?php 
session_start(); // Start session to track user login status
?> -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental Co. Navbar</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: #f5f5f5;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #2c3e50;
            padding: 15px;
        }

        .navbar h1 {
            color: white;
        }

        .navbar ul {
            list-style: none;
            display: flex;
        }

        .navbar ul li {
            margin-left: 20px;
        }

        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-size: 18px;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color:  #2c3e50;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
            color : black;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }
        .notification_li img{
            width:26px;
            height:26px;
            cursor: pointer;
        }

    </style>
</head>
<body>
<header>
    <nav class="navbar">
        <h1>Car Rental Co.</h1>
        <ul>
            <li><a href="#">Home</a></li>
            <li>
            <a href="<?php echo isset($_SESSION['username']) ? './rent_your_car.php' : './parts/login.php?role=lessor'; ?>">
            Become a Renter
            </a>
            </li>

            <li><a href="./rent_a_car.php">Rent a car</a></li>
            <li><a href="./parts/login.php">Contact</a></li>
            <?php if (isset($_SESSION['username'])): ?>
                <li class="dropdown">
                    <a class="dropbtn" style="border:1px solid white;padding:5px;">
                        <?php echo $_SESSION['username']; ?>
                    </a>
                    <div class="dropdown-content">
                        <a href="./verify_account.php">Verify Account</a>
                        <a href="#">MY BOOKING</a>
                        <a href="#">My Car</a>
                        <a href="./php/logout.php">SIGN OUT</a>
                    </div>
                </li>
                <li class="notification_li"><a href="./parts/notification.php"><img src="./images/notification.png" alt="notification"></a></li>
            <?php else: ?>
                <li><a href="./parts/login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
</body>
</html>
