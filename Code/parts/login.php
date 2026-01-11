<?php
require '../php/db_connect.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role == 'renter') {
        $stmt = $conn->prepare("SELECT * FROM renters WHERE email = ?");
    } else {
        $stmt = $conn->prepare("SELECT * FROM lessors WHERE email = ?");
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user[$role . '_id'];
            $_SESSION['username'] = $user['fullname'];
            $_SESSION['role'] = $role;

            if ($role == 'renter') {
                header("Location: ../home_renter.php");
            } else {
                header("Location: ../home_lessor.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with that email.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<style>
body {
  background-color: #e0e8f9;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.login-container {
  display: flex;
  width: 800px;
  height: 400px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  border-radius: 10px;
  overflow: hidden;
}

.image-section {
  flex: 1;
}

.image-section img {
  width: 165%;
  height: 100%;
  object-fit: cover;
}

.form-section {
  flex: 1;
  background-color: white;
  padding: 40px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.form-section h2 {
  margin-bottom: 20px;
  font-size: 24px;
  font-weight: bold;
}

.input-group {
  margin-bottom: 15px;
}

.input-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: 500;
}

.input-group input, .input-group button {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  outline: none;
}

.role-selection {
  margin-bottom: 15px;
}

.role-selection label {
  margin-right: 10px;
}

button {
  width: 100%;
  padding: 10px;
  background-color: #ff6b81;
  color: white;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #ff4c61;
}

.signup-text {
  margin-top: 15px;
  text-align: center;
}

.signup-text a {
  color: #4a90e2;
  text-decoration: none;
}

.signup-text a:hover {
  text-decoration: underline;
}
</style>

<div class="login-container">
  <div class="image-section">
    <img src="../images/car_for_login.png" alt="Car Image">
  </div>
  <div class="form-section">
    <h2>Login</h2>
    <form action="" method="POST">
      <?php if (!empty($error)): ?>
        <script>
          alert('<?php echo $error; ?>');
        </script>
      <?php endif; ?>
      <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your Email" required>
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your Password" required>
      </div>
      <div class="role-selection">
        <label>Role:</label>
        <input type="radio" id="renter" name="role" value="renter" required>
        <label for="renter">Car Renter</label>
        <input type="radio" id="lessor" name="role" value="lessor" required>
        <label for="lessor">Car Lessor</label>
      </div>
      <button type="submit">Login</button>
      <p class="signup-text">
        Don't have an account? <a href="./signup.php">Sign up</a>
      </p>
    </form>
  </div>
</div>

</body>
</html>