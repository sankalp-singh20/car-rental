<?php
require '../php/db_connect.php'; // Database configuration file

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    // Server-side validation
    if (str_word_count($fullname) < 2) {
        $errors[] = "Full Name must contain at least two words.";
    }

    if (preg_match('/[0-9]/', $fullname)) {
        $errors[] = "Full Name cannot contain numbers.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    // Check if email already exists
    if ($role == 'renter') {
        $stmt = $conn->prepare("SELECT email FROM renters WHERE email = ?");
    } else {
        $stmt = $conn->prepare("SELECT email FROM lessors WHERE email = ?");
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = "Email is already registered.";
    }
    $stmt->close();

    if (empty($errors)) {
        if ($role == 'renter') {
            $stmt = $conn->prepare("INSERT INTO renters (fullname, email, password) VALUES (?, ?, ?)");
        } else {
            $stmt = $conn->prepare("INSERT INTO lessors (fullname, email, password) VALUES (?, ?, ?)");
        }
        $stmt->bind_param("sss", $fullname, $email, $password);

        if ($stmt->execute()) {
            header("Location: signup.php?success=1");
            exit();
        } else {
            $errors[] = "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Page</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function validateField(field, value, role) {
            const formData = new FormData();
            formData.append('field', field);
            formData.append('value', value);
            formData.append('role', role);

            fetch('validate_signup.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const errorElement = document.getElementById(field + '-error');
                if (!data.success) {
                    errorElement.textContent = data.errors.join("\n");
                } else {
                    errorElement.textContent = '';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred: ' + error.message);
            });
        }

        document.addEventListener("DOMContentLoaded", () => {
            const fullnameInput = document.getElementById('fullname');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const roleInputs = document.querySelectorAll('input[name="role"]');

            fullnameInput.addEventListener('keyup', () => {
                const role = document.querySelector('input[name="role"]:checked') ? document.querySelector('input[name="role"]:checked').value : '';
                validateField('fullname', fullnameInput.value, role);
            });

            emailInput.addEventListener('keyup', () => {
                const role = document.querySelector('input[name="role"]:checked') ? document.querySelector('input[name="role"]:checked').value : '';
                validateField('email', emailInput.value, role);
            });

            passwordInput.addEventListener('keyup', () => {
                const role = document.querySelector('input[name="role"]:checked') ? document.querySelector('input[name="role"]:checked').value : '';
                validateField('password', passwordInput.value, role);
            });

            roleInputs.forEach(roleInput => {
                roleInput.addEventListener('change', () => {
                    validateField('email', emailInput.value, roleInput.value);
                });
            });
        });

        function validateForm() {
    const fullname = document.getElementById('fullname').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const role = document.querySelector('input[name="role"]:checked')?.value;

    // Clear previous errors
    document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

    const formData = new FormData();
    formData.append('fullname', fullname);
    formData.append('email', email);
    formData.append('password', password);
    formData.append('role', role);

    fetch('validate_signup.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            // Display errors in respective fields
            data.errors.forEach(error => {
                if (error.includes('Full Name')) {
                    document.getElementById('fullname-error').textContent = error;
                } else if (error.includes('Email')) {
                    document.getElementById('email-error').textContent = error;
                } else if (error.includes('Password')) {
                    document.getElementById('password-error').textContent = error;
                } else {
                    alert(error); // General errors
                }
            });
        } else {
            // Submit the form if validation passes
            document.getElementById('signup-form').submit();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred: ' + error.message);
    });

    return false; // Prevent form submission until validation is complete
}
    </script>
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
            width: 900px;
            height: 500px;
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

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
        }

        .input-group .error-message {
            color: red;
            font-size: 18px;
            margin-top: 5px;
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

        .error-messages {
            color: red;
            margin-bottom: 15px;
            font-size: 18px;
        }
    </style>

    <div class="login-container">
        <div class="image-section">
            <img src="../images/car_for_login.png" alt="Car Image">
        </div>
        <div class="form-section">
            <h2>Sign Up</h2>
            <?php if (!empty($errors)): ?>
                <script>
                    alert('<?php echo implode("\\n", array_map('htmlspecialchars', $errors)); ?>');
                </script>
            <?php endif; ?>
            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                <script>
                    alert('Registration successful');
                </script>
            <?php endif; ?>
            <form id="signup-form" action="" method="POST" onsubmit="return validateForm()">
                <div class="input-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" placeholder="Enter your Full Name" required>
                    <div id="fullname-error" class="error-message"></div>
                </div>
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your Email" required>
                    <div id="email-error" class="error-message"></div>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your Password" required>
                    <div id="password-error" class="error-message"></div>
                </div>
                <div class="role-selection">
                    <label>Role:</label>
                    <input type="radio" id="renter" name="role" value="renter" required>
                    <label for="renter">Car Renter</label>
                    <input type="radio" id="lessor" name="role" value="lessor" required>
                    <label for="lessor">Car Lessor</label>
                </div>
                <button type="submit">Sign Up</button>
                <p class="signup-text">
                    Already have an account? <a href="./login.php">Login</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>