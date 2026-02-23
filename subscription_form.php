<?php
session_start();
require_once 'db_connection.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_SESSION['customer_id'];
    $subscription_type_id = $_POST['subscription_type_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    
    $query = "INSERT INTO subscription_mst (customer_id, subscription_type_id, start_date, end_date, status) 
              VALUES (?, ?, ?, ?, 'Pending')";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iiss", $customer_id, $subscription_type_id, $start_date, $end_date);

    if ($stmt->execute()) {
        $subscription_id = $stmt->insert_id;
        header("Location: subscription_confirmation.php?subscription_id=" . $subscription_id);
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/subscription_form.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h2>Subscription Form</h2>

        <?php if (!empty($message)) echo $message; ?>

        <form action="" method="POST">
            <input type="hidden" id="customer_id" name="customer_id" value="<?php echo isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : ''; ?>">

            <div class="form-group">
                <label for="subscription_type">Subscription Type:</label>
                <select id="subscription_type_id" name="subscription_type_id" required onchange="updatePrice()">
                    <option value="1" data-price="1500">Monthly</option>
                    <option value="2" data-price="4000">Quarterly</option>
                    <option value="3" data-price="15000">Annually</option>
                </select>
            </div>

            <div class="form-group">
                <label for="start_date">Start Date:</label>
                <input type="date" id="start_date" name="start_date" required onchange="calculateEndDate()">
            </div>

            <div class="form-group">
                <label for="end_date">End Date:</label>
                <input type="date" id="end_date" name="end_date" readonly>
            </div>

            <div class="form-group">
                <label for="price">Total Price (Rs.):</label>
                <input type="text" id="price" name="price" value="1500" readonly>
            </div>

            <input type="hidden" name="status" value="Active">

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>
    <footer class="footer-container">
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
    <script>
        function updatePrice() {
            let subscriptionType = document.getElementById('subscription_type_id');
            let priceInput = document.getElementById('price');
            let selectedOption = subscriptionType.options[subscriptionType.selectedIndex];
            priceInput.value = selectedOption.getAttribute("data-price");
            calculateEndDate(); // Update end date based on selected subscription type
        }

        function calculateEndDate() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const subscriptionType = document.getElementById('subscription_type_id').value;
            let daysToAdd = (subscriptionType == 1) ? 30 : (subscriptionType == 2 ? 90 : 365);

            if (startDateInput.value) {
                let startDate = new Date(startDateInput.value);
                startDate.setDate(startDate.getDate() + daysToAdd);
                endDateInput.value = startDate.toISOString().split('T')[0];
            } else {
                endDateInput.value = "";
            }
        }

        // Call calculateEndDate on page load to set initial end date
        window.onload = updatePrice;
    </script>
    

</body>
</html>