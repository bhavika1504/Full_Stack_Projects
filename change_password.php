
<?php
session_start();
include 'db_connection.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $oldpass = trim($_POST['oldpass']);
    $newpass = trim($_POST['password']);
    
    // Check if the user is logged in as a Customer or Service Provider
    if (isset($_SESSION['customer_id'])) {
        $user_id = $_SESSION['customer_id'];
        $table = "customer_reg_mst";
        $id_column = "customer_id";
    } elseif (isset($_SESSION['provider_id'])) {
        $user_id = $_SESSION['provider_id'];
        $table = "service_provider_reg_mst";
        $id_column = "provider_id";
    } else {
        echo "<script>alert('Unauthorized access!'); window.history.back();</script>";
        exit;
    }

    // Fetch the stored password from the respective table
    $query = "SELECT password, email FROM $table WHERE $id_column = '$user_id'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $storedPassword = $row['password'];
        $email = $row['email']; // Get email to update login_mst
    } else {
        echo "<script>alert('User not found!'); window.history.back();</script>";
        exit;
    }

    // Verify old password (Plain text comparison)
    if ($oldpass !== $storedPassword) {
        echo "<script>alert('Old password is incorrect!'); window.history.back();</script>";
        exit;
    }

    // Update password in the respective user table
    $updateUserQuery = "UPDATE $table SET password = '$newpass' WHERE $id_column = '$user_id'";

    // Update password in login_mst
    $updateLoginQuery = "UPDATE login_mst SET password = '$newpass' WHERE email = '$email'";

    // Execute both queries
    $userUpdate = mysqli_query($conn, $updateUserQuery);
    $loginUpdate = mysqli_query($conn, $updateLoginQuery);

    if ($userUpdate && $loginUpdate) {
        echo "<script>alert('Password changed successfully!'); window.location.href = 'login.php';</script>";
    } else {
        echo "<script>alert('Error updating password.'); window.history.back();</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
    body {
            position: relative;
            margin: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.1);
            background-size: cover;
            background-position: center;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('bgImage.jpg'); /* Replace with your background image */
            background-size: cover;
            background-position: center;
            filter: blur(8px);
            z-index: -1;
        }

        #navigate {
            width: 100%;
            margin-bottom: 30%;
        }
  
        .card {
            margin: 50px auto;
            padding: 20px;
            width: 100%;
            max-width: 500px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #dd2d50;
            font-weight: bold;
        }

        .form-control {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #ff6584;
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 70%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
        }

        button {
            padding: 12px;
            background-color: #ff6584;
            color: white;
            font-size: 1.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }

        button:hover {
            background-color: #ff4a6d;
        }

        small {
            font-size: 12px;
            color: #e74c3c;
        }

        #passwordError {
            font-size: 14px;
            color: #e74c3c;
            margin-top: 5px;
        }
        footer {
    text-align: center;
    background-color: #D81B60;
    color: #fff;
    padding: 10px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
}

footer p {
    margin: 0;
    font-size: 14px;
}

        @media (max-width: 768px) {
            .card {
                width: 90%;
                padding: 20px;
            }

            h2 {
                font-size: 1.8rem;
            }
        }

    </style>
    <script>
        function validatePassword() {
            let password = document.getElementById("password").value;
            let confirmPassword = document.getElementById("confirmPassword").value;
            let passwordError = document.getElementById("passwordError");
            let submitBtn = document.getElementById("submitBtn");
            let passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            
            if (!password) {
                passwordError.innerText = "Password is required";
            } else if (!passwordRegex.test(password)) {
                passwordError.innerText = "Password must be at least 8 characters, include a number & special character";
            } else if (password !== confirmPassword) {
                passwordError.innerText = "Passwords do not match";
            } else {
                passwordError.innerText = "";
                submitBtn.disabled = false;
                return true;
            }
            submitBtn.disabled = true;
            return false;
        }

        function togglePassword(fieldId) {
            let field = document.getElementById(fieldId);
            let icon = document.getElementById(fieldId + "Icon");
            field.type = field.type === "password" ? "text" : "password";
            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
        }
        function redirectToLogin() {
        if (validatePassword()) {
            alert("Password Changed Successfully");
            window.location.href = "login.php"; 
        }
    }
    </script>
</head>
<body>
    <div id="navigate">
        <?php include 'header.php'?>
    <div class="card">
        <h2 class="text-center text-danger">Change Password</h2>
        <form onsubmit="return validatePassword()">
            <div class="mb-3">
                <label for="email" class="form-label">E-MAIL</label>
                <input type="email" id="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="mb-3 password-wrapper">
                <label for="oldpass" class="form-label">Old Password</label>
                <input type="password" id="oldpass" class="form-control" placeholder="Enter old password" required>
                <i class="fa fa-eye toggle-password" id="oldpassIcon" onclick="togglePassword('oldpass')"></i>
            </div>
            <div class="mb-3 password-wrapper">
                <label for="password" class="form-label">New Password</label>
                <input type="password" id="password" class="form-control" placeholder="Enter new password" onkeyup="validatePassword()" required>
                <i class="fa fa-eye toggle-password" id="passwordIcon" onclick="togglePassword('password')"></i>
            </div>
            <div class="mb-3 password-wrapper">
                <label for="confirmPassword" class="form-label">Confirm Password</label>
                <input type="password" id="confirmPassword" class="form-control" placeholder="Re-enter password" onkeyup="validatePassword()" required>
                <i class="fa fa-eye toggle-password" id="confirmPasswordIcon" onclick="togglePassword('confirmPassword')"></i>
            </div>
            <small id="passwordError"></small>
            <button type="submit" id="submitBtn" class="btn btn-danger w-100" disabled onclick="redirectToLogin()">Change Password</button>
        </form>
    </div>
    </div>
    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</body>
</html>
