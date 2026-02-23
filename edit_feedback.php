<?php
session_start();
require_once 'db_connection.php';

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$feedback_id = intval($_GET['feedback_id'] ?? 0);

if ($feedback_id <= 0) {
    die("Invalid feedback ID.");
}

// Fetch existing feedback details
$sql = "SELECT f.rating, f.comments, m.menu_name FROM feedback_mst f 
        JOIN order_items_tbl oi ON f.order_item_id = oi.order_item_id
        JOIN menu_mst m ON oi.menu_id = m.menu_id
        WHERE f.feedback_id = ? AND f.customer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $feedback_id, $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Feedback not found or unauthorized.");
}

$feedback = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_rating = intval($_POST['rating']);
    $new_comments = trim($_POST['comments']);

    if ($new_rating >= 1 && $new_rating <= 5 && !empty($new_comments)) {
        $update_sql = "UPDATE feedback_mst SET rating = ?, comments = ? WHERE feedback_id = ? AND customer_id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("isii", $new_rating, $new_comments, $feedback_id, $customer_id);
        $stmt->execute();
        $stmt->close();

        // Correct way to show alert and redirect
        echo "<script>
                alert('Feedback updated successfully!');
                window.location.href = 'feedback.php';
              </script>";
        exit();
    }
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Feedback</title>
    <link rel="stylesheet" href="css/edit_feedback.css">
</head>
<body>
    <header><?php include 'header.php';?></header>
    
    <div class="container">
        <h2>Edit Feedback</h2>
        <form action="" method="POST">
            <p><strong>Item:</strong> <?php echo htmlspecialchars($feedback['menu_name']); ?></p>

            <label for="rating">Rating (1-5):</label>
            <input type="number" id="rating" name="rating" value="<?php echo htmlspecialchars($feedback['rating']); ?>" min="1" max="5" required>

            <label for="comments">Comments:</label>
            <textarea id="comments" name="comments" required><?php echo htmlspecialchars($feedback['comments']); ?></textarea>

            <button type="submit">Update Feedback</button>
            <a href="feedback.php" class="cancel-button">Cancel</a>
        </form>
    </div>
</body>
</html>
