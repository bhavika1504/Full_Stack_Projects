<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Ensure PHPMailer is installed
require 'db_connection.php'; // Include your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Invalid email address."]);
        exit;
    }

    // Check if the email exists in the database
    $stmt = $conn->prepare("SELECT user_id FROM login_mst WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        echo json_encode(["status" => "error", "message" => "Email not found."]);
        exit;
    }
    
    $stmt->bind_result($user_id);
    $stmt->fetch();
    $stmt->close();

    // Generate secure token
    $token = bin2hex(random_bytes(32));
    $hashedToken = hash("sha256", $token);
    $expiresAt = date("Y-m-d H:i:s", strtotime("+1 hour")); // Token valid for 1 hour

    // Store token in database
    $updateStmt = $conn->prepare("UPDATE login_mst SET reset_token = ?, token_expires_at = ? WHERE user_id = ?");
    $updateStmt->bind_param("ssi", $hashedToken, $expiresAt, $user_id);
    $updateStmt->execute();
    $updateStmt->close();

    // Send Reset Email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'bhavikamulani2004@gmail.com';
        $mail->Password = 'xdqdmtanhcnvknwe'; // Use App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        $mail->setFrom('bhavikamulani2004@gmail.com', 'Tiffins by Naari');
        $mail->addAddress($email);
        $mail->Subject = 'Password Reset Request';

        // Reset Link
        $reset_link = "http://localhost/tiffinsByNaari/reset_password.php?token=" . urlencode($token) . "&email=" . urlencode($email);
        $mail->Body = "Click the link to reset your password: $reset_link\n\nThis link expires in 1 hour.";

        $mail->send();
        echo json_encode(["status" => "success", "message" => "Reset link sent to your email."]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Email could not be sent. Error: {$mail->ErrorInfo}"]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="css/forgot_pass.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        function sendResetEmail(event) {
            event.preventDefault();
            let email = document.getElementById("email").value;
            let emailError = document.getElementById("emailError");
            let successAlert = document.getElementById("successAlert");

            if (!email) {
                emailError.innerText = "Email is required";
                return;
            }

            fetch("", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "email=" + encodeURIComponent(email)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    successAlert.style.display = "block";
                    setTimeout(() => window.location.href = "login.php", 3000);
                } else {
                    emailError.innerText = data.message;
                }
            });
        }
    </script>
</head>
<body>
    <?php include "header.php"; ?>
    <div class="container d-flex justify-content-center align-items-center" style="height:50vh;">
        <div class="card p-4 shadow" style="width: 800px;">
            <h2 class="text-center text-danger">Forgot Password</h2>
            <div id="successAlert" class="alert alert-success" style="display:none;">Reset link sent! Redirecting...</div>
            <form onsubmit="sendResetEmail(event)">
                <div class="mb-3">
                    <label for="email" class="form-label">Enter your email</label>
                    <input type="email" id="email" class="form-control" placeholder="example@mail.com">
                    <small id="emailError" class="text-danger"></small>
                </div>
                <button type="submit" class="btn btn-danger w-100">Submit</button>
            </form>
        </div>
    </div>
    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</body>
</html>
