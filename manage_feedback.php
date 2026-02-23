<?php
include 'db_connection.php';

// DELETE feedback if requested
if (isset($_GET['delete_id'])) {
    $feedback_id = $_GET['delete_id'];

    $sql = "DELETE FROM feedback_mst WHERE feedback_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $feedback_id);

    if ($stmt->execute()) {
        echo "<script>alert('Feedback deleted successfully!'); window.location.href='manage_feedback.php';</script>";
    } else {
        echo "<script>alert('Error deleting feedback.'); window.location.href='manage_feedback.php';</script>";
    }

    $stmt->close();
}


$sql = "SELECT 
            f.feedback_id, 
            CONCAT(c.first_name, ' ', c.last_name) AS customer_name, 
            f.comments AS feedback, 
            f.rating, 
            f.feedback_date 
        FROM feedback_mst f
        LEFT JOIN order_items_tbl oi ON f.order_item_id = oi.order_item_id
        LEFT JOIN order_mst o ON oi.order_id = o.order_id
        LEFT JOIN customer_reg_mst c ON f.customer_id = c.customer_id";



$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Feedback</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manage_feedback.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<header>
    <?php include 'sidebar.php'; ?>
</header>

<div class="container">
    <h1>Manage Feedback</h1>

    <table class="feedback-table">
        <thead>
            <tr>
    
                <th>Customer Name</th>
                <th>Feedback</th>
                <th>Rating</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                      
                        <td><?= htmlspecialchars($row['customer_name']); ?></td>
                        <td><?= htmlspecialchars($row['feedback']); ?></td>
                        <td><?= $row['rating']; ?></td>
                        <td><?= date('d-m-Y', strtotime($row['feedback_date'])); ?></td>
                        <td>
                            <button class="delete-btn" onclick="deleteFeedback(<?= $row['feedback_id']; ?>)">
                            <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </td>

                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No feedback available</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<footer>
    <p>Tiffins By Naari</p>
</footer>

<script>

function deleteFeedback(id) {
    if (confirm("Are you sure you want to delete this feedback?")) {
        window.location.href = "manage_feedback.php?delete_id=" + id;
    }
}
</script>

</body>
</html>
