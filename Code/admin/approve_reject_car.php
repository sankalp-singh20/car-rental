<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../php/db_connect.php';
require '../vendor/autoload.php'; // Include PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_id = $_POST['car_id'] ?? null;
    $action = $_POST['action'] ?? null;
    $rejection_reason = $_POST['rejection_reason'] ?? null;

    // Fetch the lessor's email address
    $stmt = $conn->prepare("SELECT l.email FROM cars c JOIN lessors l ON c.lessor_id = l.lessor_id WHERE c.car_id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $lessor = $result->fetch_assoc();
    $lessor_email = $lessor['email'];
    $stmt->close();

    if ($car_id && $action) {
        if ($action === 'approve') {
            $stmt = $conn->prepare("UPDATE cars SET status = 'approved' WHERE car_id = ?");
            $stmt->bind_param("i", $car_id);
            $stmt->execute();
            $stmt->close();
            
            $email_subject = "Car Approval Notification";
            $email_body = "Dear User,\n\nYour car has been approved.\n\nThank you.";
            
            // Send the email using PHPMailer
            $mail = new PHPMailer(true);
            try {
                //Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through
                $mail->SMTPAuth = true;
                $mail->Username = 'albertbelbase018@gmail.com'; // SMTP username
                $mail->Password = 'nnyz rqaz pisl jfey'; // SMTP password (app password)
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                //Recipients
                $mail->setFrom('albertbelbase018@gmail.com', 'Vehicle Rental System');
                $mail->addAddress($lessor_email);

                // Content
                $mail->isHTML(false);
                $mail->Subject = $email_subject;
                $mail->Body    = $email_body;

                $mail->send();
                echo 'Message has been sent';
            } catch (Exception $e) {
                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }

            header("Location: admin_cars.php?message=Car approved successfully");
            exit();
        } elseif ($action === 'reject') {
            if (empty($rejection_reason)) {
                header("Location: view_car.php?car_id=$car_id&error=Rejection reason is required");
                exit();
            }
            
            $stmt = $conn->prepare("UPDATE cars SET status = 'rejected', rejection_reason = ? WHERE car_id = ?");
            $stmt->bind_param("si", $rejection_reason, $car_id);
            $stmt->execute();
            $stmt->close();
            
            $email_subject = "Car Rejection Notification";
            $email_body = "Dear User,\n\nYour car has been rejected for the following reason:\n\n$rejection_reason\n\nThank you.";
            
            // Send the email using PHPMailer
            $mail = new PHPMailer(true);
            try {
                //Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Set the SMTP server to send through
                $mail->SMTPAuth = true;
                $mail->Username = 'albertbelbase018@gmail.com'; // SMTP username
                $mail->Password = 'nnyz rqaz pisl jfey'; // SMTP password (app password)
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                //Recipients
                $mail->setFrom('albertbelbase018@gmail.com', 'Vehicle Rental System');
                $mail->addAddress($lessor_email);

                // Content
                $mail->isHTML(false);
                $mail->Subject = $email_subject;
                $mail->Body    = $email_body;

                $mail->send();
                echo 'Message has been sent';
            } catch (Exception $e) {
                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }

            header("Location: admin_cars.php?message=Car rejected successfully");
            exit();
        }
    }
}

header("Location: admin_cars.php?error=Invalid request");
exit();
?>