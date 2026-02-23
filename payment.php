<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link rel="stylesheet" href="css/payment.css">
</head>
<body>
    <header>
        <?php include 'header.html'; ?>
    </header>

    <div class="payment-container">
        <h1>Payment</h1>
        <div class="order-summary">
            <h3>Order Summary</h3>
            <p>Items Total: ₹420</p>
            <p>Taxes (10%): ₹42</p>
            <p><strong>Grand Total: ₹462</strong></p>
        </div>

        <div class="payment-methods">
            <h3>Select Payment Method</h3>
            <form action="payment_processing.php" method="POST">
                <div class="payment-option">
                    <input type="radio" name="payment_method" value="credit_card" id="credit_card" required>
                    <label for="phonepe">PhonePe</label>
                </div>
                <div class="payment-option">
                    <input type="radio" name="payment_method" value="upi" id="upi">
                    <label for="gpay">GPAY</label>
                </div>
                <div class="payment-option">
                    <input type="radio" name="payment_method" value="cod" id="cod">
                    <label for="other">Other</label>
                </div>
                <button type="submit" class="btn-primary">Confirm Payment</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Tiffins by Naari. All Rights Reserved.</p>
    </footer>

    <script src="payment.js"></script>
</body>
</html>
