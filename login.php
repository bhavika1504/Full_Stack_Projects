<?php
session_start();
require_once 'db_connection.php';

$email = $password = $user_type = "";
$email_err = $password_err = $user_type_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);
    }

    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    if (empty($_POST["user_type"])) {
        $user_type_err = "Please select a user type.";
    } else {
        $user_type = $_POST["user_type"];
    }

    // Proceed only if there are no input errors
    if (empty($email_err) && empty($password_err) && empty($user_type_err)) {
        $sql = "SELECT user_id, email, password FROM login_mst WHERE email = ? AND user_type = ?";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ss", $email, $user_type);

            if ($stmt->execute()) {
                $stmt->store_result();

                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $db_email, $db_password);
                    $stmt->fetch();


                    if ($password === $db_password) {
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["email"] = $email;
                        $_SESSION["user_type"] = $user_type;


                        if ($user_type == "Customer") {
                            $sql = "SELECT customer_id FROM customer_reg_mst WHERE user_id = ?";
                            if ($customer_stmt = $conn->prepare($sql)) {
                                $customer_stmt->bind_param("i", $id);
                                $customer_stmt->execute();
                                $customer_stmt->bind_result($customer_id);
                                if ($customer_stmt->fetch()) {
                                    $_SESSION["customer_id"] = $customer_id;
                                }
                                $customer_stmt->close();
                            }
                            header("location: index.php");
                        } elseif ($user_type == "ServiceProvider") {
                            $sql = "SELECT provider_id FROM service_provider_reg_mst WHERE user_id = ?";
                            if ($provider_stmt = $conn->prepare($sql)) {
                                $provider_stmt->bind_param("i", $id);
                                $provider_stmt->execute();
                                $provider_stmt->bind_result($provider_id);
                                if ($provider_stmt->fetch()) {
                                    $_SESSION["provider_id"] = $provider_id;
                                }
                                $provider_stmt->close();
                            }
                            header("location: service_provider.php");
                        } elseif ($user_type == "Admin") {
                            $_SESSION["admin_id"] = $id; // Store admin session
                            $_SESSION["user_type"] = "Admin"; // Ensure user type is stored in the session
                            header("location: admin.php");
                            exit();
                        }

                        exit();
                    } else {
                        $password_err = "Incorrect password.";
                    }
                } else {
                    $email_err = "No account found with that email.";
                }
            } else {
                echo "Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Tiffins by Naari</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(rgba(233, 30, 99, 0.1), rgba(233, 30, 99, 0.1)), url('css/Tiffin-Alley-Slider.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 100px 2rem 2rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Decorative background elements */
        body::before,
        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            z-index: -1;
            filter: blur(100px);
            opacity: 0.4;
        }

        body::before {
            top: -100px;
            left: -100px;
            background: var(--primary-color);
        }

        body::after {
            bottom: -100px;
            right: -100px;
            background: var(--accent-color);
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border-radius: 32px;
            padding: 3.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: scaleIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .login-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .login-header h1 {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--secondary-color);
            margin-bottom: 0.75rem;
            letter-spacing: -1px;
        }

        .form-group {
            margin-bottom: 1.75rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: var(--text-main);
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .form-control {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
            font-family: inherit;
            background: rgba(255, 255, 255, 0.5);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 10px 25px -5px rgba(233, 30, 99, 0.2);
            transform: translateY(-2px);
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-btn {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.3s ease;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-btn:hover {
            color: var(--primary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .error-msg {
            color: #d63031;
            font-size: 0.85rem;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }

        .error-msg::before {
            content: '\f06a';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
        }

        .auth-footer {
            text-align: center;
            margin-top: 3rem;
            font-size: 0.95rem;
            color: var(--text-muted);
        }

        .auth-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 700;
            padding: 2px 4px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .auth-footer a:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23636E72' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 18px;
        }

        .btn-naari {
            height: 56px;
            border-radius: 16px;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="login-header">
            <a href="index.php"><img src="images/logo.png" alt="Logo" style="height: 60px; margin-bottom: 1.5rem;"></a>
            <h1>Welcome Back</h1>
            <p class="text-muted">Login to manage your delicious tiffins</p>
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" novalidate>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="name@example.com"
                    value="<?php echo htmlspecialchars($email); ?>">
                <?php if (!empty($email_err))
                    echo '<span class="error-msg">' . $email_err . '</span>'; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••">
                    <i class="fa fa-eye toggle-btn" onclick="togglePass()"></i>
                </div>
                <?php if (!empty($password_err))
                    echo '<span class="error-msg">' . $password_err . '</span>'; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Account Type</label>
                <select name="user_type" class="form-control">
                    <option value="" disabled selected>Select User Type</option>
                    <option value="Customer" <?php echo ($user_type == "Customer") ? "selected" : ""; ?>>Customer</option>
                    <option value="Admin" <?php echo ($user_type == "Admin") ? "selected" : ""; ?>>Admin</option>
                    <option value="ServiceProvider" <?php echo ($user_type == "ServiceProvider") ? "selected" : ""; ?>>
                        Service Provider</option>
                </select>
                <?php if (!empty($user_type_err))
                    echo '<span class="error-msg">' . $user_type_err . '</span>'; ?>
            </div>

            <button type="submit" class="btn-naari btn-primary w-100 justify-content-center mt-3">
                Sign In <i class="fas fa-arrow-right ml-2"></i>
            </button>

            <div class="auth-footer">
                <p>New to Naari? <a href="registration.php">Create an account</a></p>
                <p><a href="forgot_password.php">Forgot your password?</a></p>
            </div>
        </form>
    </div>

    <script>
        function togglePass() {
            const pwd = document.getElementById('password');
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html>