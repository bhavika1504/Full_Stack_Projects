<?php
session_start();
include 'db_connection.php';

if (isset($_POST['submit'])) {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $specialties = mysqli_real_escape_string($conn, $_POST['Specialties']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $city_id = mysqli_real_escape_string($conn, $_POST['city']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $street = mysqli_real_escape_string($conn, $_POST['street']);

    $sql_address = "INSERT INTO ADDRESS_TABLE (street, city_id, postal_code) 
                    VALUES ('$street', '$city_id', '$pincode')";

    if ($conn->query($sql_address) === TRUE) {
        $address_id = $conn->insert_id;

        $sql_provider = "INSERT INTO SERVICE_PROVIDER_REG_MST (first_name, last_name, email, phone, specialties, experience_years, rating, password, address_id) 
                         VALUES ('$first_name', '$last_name', '$email', '$phone', '$specialties', '$experience', '$rating', '$password', '$address_id')";

        if ($conn->query($sql_provider) === TRUE) {
            $provider_id = $conn->insert_id;

            // Also insert into login_mst
            $sql_login = "INSERT INTO login_mst (user_id, email, password, user_type) 
                          VALUES ('$provider_id', '$email', '$password', 'Service Provider')";

            if ($conn->query($sql_login) === TRUE) {
                echo "<script>alert('Registration successful! Please login.'); window.location.href='login.php';</script>";
            } else {
                echo "Error inserting into login_mst: " . $conn->error;
            }
        } else {
            echo "Error inserting into SERVICE_PROVIDER_REG_MST: " . $conn->error;
        }
    } else {
        echo "Error inserting into ADDRESS_TABLE: " . $conn->error;
    }
}

if (isset($_POST['city_id']) && !empty($_POST['city_id'])) {
    $city_id = intval($_POST['city_id']);
    $sql_city_details = "SELECT city_table.state_id, state_table.state_name, country_table.country_id, country_table.country_name 
    FROM city_table 
    JOIN state_table ON city_table.state_id = state_table.state_id 
    JOIN country_table ON state_table.country_id = country_table.country_id 
    WHERE city_table.city_id = $city_id";

    $result = $conn->query($sql_city_details);

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode([
            'state_name' => $data['state_name'],
            'country_name' => $data['country_name']
        ]);
    } else {
        echo json_encode([]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Naari | Tiffins by Naari</title>

    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background: linear-gradient(rgba(233, 30, 99, 0.05), rgba(233, 30, 99, 0.05)), url('css/Tiffin-Alley-Slider.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            padding: 120px 20px 60px;
        }

        .reg-card {
            max-width: 1000px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 32px;
            padding: 4rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.5);
            animation: fadeIn 0.8s ease;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--secondary-color);
            margin-bottom: 10px;
            letter-spacing: -1px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: var(--secondary-color);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .span-2 {
            grid-column: span 2;
        }

        .span-3 {
            grid-column: span 3;
        }

        .btn-register {
            grid-column: span 3;
            margin-top: 30px;
            padding: 16px;
            font-size: 1.1rem;
            font-weight: 800;
        }

        @media (max-width: 992px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }

            .span-3,
            .btn-register {
                grid-column: span 2;
            }
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .span-2,
            .span-3,
            .btn-register {
                grid-column: span 1;
            }

            .reg-card {
                padding: 2.5rem 2rem;
            }
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23E91E63' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 18px;
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="reg-card">
        <header class="form-header">
            <h1 class="text-gradient">Become a Naari</h1>
            <p class="text-muted">Start your journey as a culinary partner and empower your kitchen.</p>
        </header>

        <form action="service_prov_reg.php" method="POST" class="form-grid">
            <div class="form-group">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" required placeholder="e.g. Anjali">
            </div>

            <div class="form-group">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" required placeholder="e.g. Deshmukh">
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required placeholder="anjali@example.com">
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" required placeholder="10-digit number"
                    pattern="^[0-9]{10}$">
            </div>

            <div class="form-group span-2">
                <label class="form-label">Specialties</label>
                <input type="text" name="Specialties" class="form-control" required
                    placeholder="e.g. North Indian, Gujarati, Baking">
            </div>

            <div class="form-group">
                <label class="form-label">Experience (Years)</label>
                <input type="number" name="experience" class="form-control" required placeholder="Years">
            </div>

            <div class="form-group">
                <label class="form-label">Desired Rating / Goal</label>
                <input type="number" step="0.1" name="rating" class="form-control" required placeholder="e.g. 4.8">
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required
                    placeholder="Pick a strong password" minlength="6">
            </div>

            <div class="form-group span-3">
                <label class="form-label">Business Address (Street/Area)</label>
                <input type="text" name="street" class="form-control" required placeholder="Full street details">
            </div>

            <div class="form-group">
                <label class="form-label">City</label>
                <select id="city" name="city" class="form-control" required>
                    <option value="">Select City</option>
                    <?php
                    $sql_city = "SELECT city_id, city_name FROM city_table";
                    $result_city = $conn->query($sql_city);
                    while ($row = $result_city->fetch_assoc()) {
                        echo '<option value="' . $row['city_id'] . '">' . $row['city_name'] . '</option>';
                    } ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">State</label>
                <input type="text" id="state" name="state" class="form-control" readonly placeholder="Auto-filled">
            </div>

            <div class="form-group">
                <label class="form-label">Country</label>
                <input type="text" id="country" name="country" class="form-control" readonly placeholder="Auto-filled">
            </div>

            <div class="form-group span-3">
                <label class="form-label">Pincode</label>
                <input type="text" name="pincode" class="form-control" required placeholder="6-digit code"
                    pattern="^[0-9]{6}$">
            </div>

            <button type="submit" name="submit" class="btn-naari btn-primary btn-register">
                Start My Journey as a Naari <i class="fas fa-heart ml-2"></i>
            </button>
        </form>

        <footer class="text-center mt-5">
            <p class="text-muted">Already a partner? <a href="login.php" class="text-primary fw-bold">Sign In</a></p>
        </footer>
    </main>

    <script>
        $(document).ready(function () {
            $('#city').change(function () {
                var city_id = $(this).val();
                if (city_id) {
                    $.ajax({
                        url: 'service_prov_reg.php',
                        type: 'POST',
                        dataType: 'json',
                        data: { city_id: city_id },
                        success: function (data) {
                            if (data.state_name && data.country_name) {
                                $('#state').val(data.state_name);
                                $('#country').val(data.country_name);
                            }
                        }
                    });
                } else {
                    $('#state').val('');
                    $('#country').val('');
                }
            });
        });
    </script>
</body>

</html>