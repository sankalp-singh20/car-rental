<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Details Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            padding: 20px;
            text-align: center;
        }
        .card h2 {
            margin: 0 0 10px;
        }
        .card p {
            margin: 5px 0;
        }
        .card .price {
            font-weight: bold;
        }
        .card .read-more {
            background-color: #ccc;
            border: none;
            color: #000;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }
        .card .read-more:hover {
            background-color: #bbb;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Car Images</h2>
    <h3>Car Name</h3>
    <p>Short Description</p>
    <p>Fuel Type</p>
    <p>Seating Capacity</p>
    <p class="price">Price Per Day:</p>
    <button class="read-more">Read More</button>
</div>

</body>
</html>
