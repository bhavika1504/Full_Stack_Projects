<?php
// Start session and connect to the database
session_start();
require_once 'db_connection.php';

$unauthorized = !isset($_SESSION['customer_id']);

if (!$unauthorized) {
    // Get customer ID from session
    $customer_id = intval($_SESSION['customer_id']);

    // Handle form submission (New Feedback)
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $rating = intval($_POST['rating']);
        $comments = trim($_POST['comments']);
        $order_item_id = intval($_POST['order_item_id']);
        $feedback_date = date('Y-m-d H:i:s');

        if ($rating >= 1 && $rating <= 5 && !empty($comments) && $order_item_id > 0) {
            $sql = "INSERT INTO feedback_mst (customer_id, rating, comments, order_item_id, feedback_date) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iisis", $customer_id, $rating, $comments, $order_item_id, $feedback_date);
            $stmt->execute();
            $stmt->close();
        }
    }

    // Fetch feedback
    $feedbacks = [];
    $sql = "SELECT f.feedback_id, f.customer_id, CONCAT(c.first_name, ' ', c.last_name) AS customer_name, m.menu_name, f.rating, f.comments, f.feedback_date
            FROM feedback_mst f
            JOIN customer_reg_mst c ON f.customer_id = c.customer_id
            JOIN order_items_tbl oi ON f.order_item_id = oi.order_item_id
            JOIN menu_mst m ON oi.menu_id = m.menu_id
            ORDER BY f.feedback_date DESC";

    $result = $conn->query($sql);
    if ($result) {
        $feedbacks = $result->fetch_all(MYSQLI_ASSOC);
        $result->close();
    }

    // Fetch ordered items for dropdown
    $ordered_items = [];
    $sql = "SELECT oi.order_item_id, m.menu_name 
            FROM order_items_tbl oi
            JOIN order_mst o ON oi.order_id = o.order_id
            JOIN menu_mst m ON oi.menu_id = m.menu_id
            WHERE o.customer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $order_result = $stmt->get_result();
    while ($row = $order_result->fetch_assoc()) {
        $ordered_items[] = $row;
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Feedback</title>
    <link rel="stylesheet" href="css/feedback.css">
</head>
<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    <div class="container">
        <h2>Customer Feedback</h2>

        <?php if ($unauthorized): ?>
            <p class="error-message">Unauthorized Access. Please log in as a Customer.</p>
        <?php else: ?>

            <!-- Display feedback -->
            <?php if (!empty($feedbacks)): ?>
                <?php foreach ($feedbacks as $feedback): ?>
                    <div class="feedback-card">
                        <div class="feedback-header">
                            <h4><?php echo htmlspecialchars($feedback['customer_name']); ?></h4>
                            <div class="rating-stars">
                                <?php for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $feedback['rating'] ? '⭐' : '☆';
                                } ?>
                            </div>
                            <!-- Show edit icon only for logged-in user -->
                            <?php if ($feedback['customer_id'] == $customer_id): ?>
                                <a href="edit_feedback.php?feedback_id=<?php echo $feedback['feedback_id']; ?>" class="edit-icon">🖊️</a>
                            <?php endif; ?>
                        </div>
                        <div class="feedback-body">
                            <p><strong>Item:</strong> <?php echo htmlspecialchars($feedback['menu_name']); ?></p>
                            <p>"<?php echo htmlspecialchars($feedback['comments']); ?>"</p>
                            <p><em>Submitted on: <?php echo htmlspecialchars($feedback['feedback_date']); ?></em></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No feedback available at the moment.</p>
            <?php endif; ?>

        <?php endif; ?>
    </div>
    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>
</body>
</html>
