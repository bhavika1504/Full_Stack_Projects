<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="css/cart.css">
</head>
<body>
    <header>
        <?php include 'header.html'; ?>
    </header>

    <div class="cart-container">
        <h1>Your Cart <span id="item-count"></span></h1>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="cart-items">
                <tr>
                    <td>
                        <span class="item-name">Paneer Tikka Wrap</span><br>
                        <span class="item-description">Soft wrap stuffed with paneer and veggies</span>
                    </td>
                    <td>₹120</td>
                    <td>
                        <button class="quantity-btn">-</button>
                        <span class="quantity">1</span>
                        <button class="quantity-btn">+</button>
                    </td>
                    <td>₹120</td>
                </tr>
                <tr>
                    <td>
                        <span class="item-name">Vegetable Biryani</span><br>
                        <span class="item-description">Spicy and aromatic rice with vegetables</span>
                    </td>
                    <td>₹150</td>
                    <td>
                        <button class="quantity-btn">-</button>
                        <span class="quantity">2</span>
                        <button class="quantity-btn">+</button>
                    </td>
                    <td>₹300</td>
                </tr>
            </tbody>
        </table>

        <div class="cart-summary">
            <div>
                <p>Subtotal:</p>
                <p id="subtotal">₹420</p><br>
            </div>
            <div>
                <p>Taxes (10%):</p>
                <p id="taxes">₹42</p><br>
            </div>
            <div>
                <p><strong>Grand Total:</strong></p>
                <p><strong id="grand-total">₹462</strong></p>
            </div>
        </div>

        <div class="cart-actions">
            <a href="menu.php" class="btn-secondary">Continue Ordering</a>
            <a href="payment.php" class="btn-primary">Proceed to Checkout</a>
        </div>
    </div>

    <footer>
        <div class="footer-container">
            <p>&copy; 2024 Tiffins by Naari. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="cart.js"></script>
</body>
</html> 