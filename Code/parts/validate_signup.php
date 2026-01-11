<?php
require '../php/db_connect.php';

$response = ['success' => true, 'errors' => []];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if validating a single field or the entire form
    if (isset($_POST['field'])) {
        // Single field validation
        $field = $_POST['field'];
        $value = $_POST['value'] ?? '';
        $role = $_POST['role'] ?? '';

        switch ($field) {
            case 'fullname':
                if (str_word_count($value) < 2) {
                    $response['errors'][] = "Full Name must contain at least two words.";
                }
                if (preg_match('/[0-9]/', $value)) {
                    $response['errors'][] = "Full Name cannot contain numbers.";
                }
                break;

            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $response['errors'][] = "Invalid email format.";
                } else {
                    // Check if email exists
                    $table = ($role == 'renter') ? 'renters' : 'lessors';
                    $stmt = $conn->prepare("SELECT email FROM $table WHERE email = ?");
                    $stmt->bind_param("s", $value);
                    $stmt->execute();
                    $stmt->store_result();
                    if ($stmt->num_rows > 0) {
                        $response['errors'][] = "Email is already registered.";
                    }
                    $stmt->close();
                }
                break;

            case 'password':
                if (strlen($value) < 8) {
                    $response['errors'][] = "Password must be at least 8 characters long.";
                }
                break;

            default:
                $response['errors'][] = "Invalid field.";
                break;
        }
    } else {
        // Full form validation (triggered during form submission)
        $fullname = $_POST['fullname'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        // Validate Full Name
        if (str_word_count($fullname) < 2) {
            $response['errors'][] = "Full Name must contain at least two words.";
        }
        if (preg_match('/[0-9]/', $fullname)) {
            $response['errors'][] = "Full Name cannot contain numbers.";
        }

        // Validate Email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['errors'][] = "Invalid email format.";
        } else {
            $table = ($role == 'renter') ? 'renters' : 'lessors';
            $stmt = $conn->prepare("SELECT email FROM $table WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $response['errors'][] = "Email is already registered.";
            }
            $stmt->close();
        }

        // Validate Password
        if (strlen($password) < 8) {
            $response['errors'][] = "Password must be at least 8 characters long.";
        }
    }

    if (!empty($response['errors'])) {
        $response['success'] = false;
    }
}

echo json_encode($response);
?>