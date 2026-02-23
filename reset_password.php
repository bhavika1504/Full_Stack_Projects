<?php
session_start();
include "db_connection.php"; // Ensure this file securely connects to your database

$error = ''; // Variable to store error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $newPassword = trim($_POST['password'] ?? '');
    $confirmPassword = trim($_POST['confirmPassword'] ?? '');

    // Validation: Check if fields are empty
    if (empty($email) || empty($newPassword) || empty($confirmPassword)) {
        $error = "All fields are required.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        // Check if the email exists in `login_mst`
        $stmt = $conn->prepare("SELECT email FROM login_mst WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $conn->begin_transaction();
            try {
                // Update password in `login_mst`
                $updateStmt = $conn->prepare("UPDATE login_mst SET password = ? WHERE email = ?");
                $updateStmt->bind_param("ss", $newPassword, $email);
                $updateStmt->execute();
                $updateStmt->close();

                // Update password in `customer_reg_mst`
                $updateStmt2 = $conn->prepare("UPDATE customer_reg_mst SET password = ? WHERE email = ?");
                $updateStmt2->bind_param("ss", $newPassword, $email);
                $updateStmt2->execute();
                $updateStmt2->close();

                // Commit transaction
                $conn->commit();

                // ✅ Store success message in session
                $_SESSION['success'] = "Password reset successfully! You can now log in with your new password.";

                header("Location: login.php");
                exit();
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Something went wrong. Try again.";
            }
        } else {
            $error = "Email not found.";
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/login.css">
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container mt-5">
        <div class="card p-4 mx-auto" style="max-width: 400px;">
            <h2 class="text-center text-danger">Reset Password</h2>

            <!-- ✅ Bootstrap Alert Notification for Errors -->
            <?php if (!empty($error)) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="reset_password.php" method="POST" onsubmit="return showToast()">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>New Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="confirmPassword" id="confirmPassword" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-danger w-100">Reset Password</button>
            </form>
        </div>
    </div>

    <!-- ✅ Bootstrap Toast Notification for Success -->
    <div id="successToast" class="toast position-fixed bottom-0 end-0 p-3" style="z-index: 1050;" role="alert">
        <div class="toast-header">
            <strong class="me-auto text-success">Success</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">
            Password reset successfully! You can now log in.
        </div>
    </div>

    <script>
        function showToast() {
            var successToast = new bootstrap.Toast(document.getElementById('successToast'));
            successToast.show();
            return true; // Allow form submission
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
