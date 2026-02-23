<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Failed</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/payment_failed.css"> <!-- Optional: add your own styling -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff5f7;
            color: #333;
            text-align: center;
            padding: 50px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 0 10px rgba(219, 0, 102, 0.2);
            border-radius: 10px;
        }

        h1 {
            color: #db0066;
        }

        .icon {
            font-size: 80px;
            color: #db0066;
        }

        .message {
            margin-top: 20px;
            font-size: 18px;
        }

        .back-btn {
            margin-top: 30px;
            padding: 10px 20px;
            background-color: #db0066;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
        }

        .back-btn:hover {
            background-color: #b90057;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="icon">❌</div>
    <h1>Payment Failed</h1>
    <p class="message">
        Oops! Something went wrong with your transaction.<br>
        <?php if (isset($_GET['msg'])): ?>
            <strong><?= htmlspecialchars($_GET['msg']) ?></strong>
        <?php else: ?>
            Please try again or use another payment method.
        <?php endif; ?>
    </p>

    <a href="payment_new.php?order_id=<?= isset($_SESSION['order_id']) ? $_SESSION['order_id'] : '' ?>" class="back-btn">Try Again</a>
</div>

</body>
</html>
