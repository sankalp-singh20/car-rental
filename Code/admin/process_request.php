<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "../php/db_connect.php";  // Ensure this file connects to your database
require '../vendor/autoload.php'; // Include PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];
    $reason = $_POST['reason'] ?? null;

    // Fetch the user's email address and role
    $stmt = $conn->prepare("
        SELECT r.email, 'renter' AS role
        FROM verification_requests v
        JOIN renters r ON v.renter_id = r.renter_id
        WHERE v.request_id = ?
        UNION
        SELECT l.email, 'lessor' AS role
        FROM verification_requests v
        JOIN lessors l ON v.lessor_id = l.lessor_id
        WHERE v.request_id = ?
    ");
    $stmt->bind_param("ii", $request_id, $request_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $user_email = $user['email'];
    $role = $user['role'];
    $stmt->close();

    // Prepare and execute the SQL statement based on the action
    if ($action === 'accept') {
        $stmt = $conn->prepare("UPDATE verification_requests SET status = 'accepted', rejection_reason = NULL WHERE request_id = ?");
        $stmt->bind_param("i", $request_id);
        $email_subject = "Verification Request Approved";
        $email_body = "Dear User,\n\nYour verification request has been approved.\n\nThank you.";
    } else if ($action === 'reject') {
        if (empty($reason)) {
            header("Location: view_verification.php?id=$request_id&error=Rejection reason is required");
            exit();
        }
        $stmt = $conn->prepare("UPDATE verification_requests SET status = 'rejected', rejection_reason = ? WHERE request_id = ?");
        $stmt->bind_param("si", $reason, $request_id);
        $email_subject = "Verification Request Rejected";
        $email_body = "Dear User,\n\nYour verification request has been rejected for the following reason:\n\n$reason\n\nThank you.";
    } else {
        echo "Error: Invalid action.";
        exit();
    }

    // Execute the statement and handle potential errors
    if ($stmt->execute()) {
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
            $mail->addAddress($user_email);

            // Content
            $mail->isHTML(false);
            $mail->Subject = $email_subject;
            $mail->Body    = $email_body;

            $mail->send();
            echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }

        header("Location: users.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>