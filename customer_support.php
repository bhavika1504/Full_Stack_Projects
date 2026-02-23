<?php
session_start();
include 'db_connection.php';

// Check if user is logged in as a customer
$unauthorized = !isset($_SESSION['customer_id']);
$issues_result = null;

if (!$unauthorized) {
    // Get customer ID from session
    $customer_id = intval($_SESSION['customer_id']);

    // Handle form submission for new queries
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['query'])) {
        $query_text = trim($_POST['query']);
        if (!empty($query_text)) {
            $query_date = date("Y-m-d H:i:s");
            $insert_query = "INSERT INTO issue_mst (customer_id, query, status, query_date, created_at) VALUES (?, ?, 'In Progress', ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("isss", $customer_id, $query_text, $query_date, $query_date);

            if (!$stmt->execute()) {
                die("Error: " . $stmt->error);
            }

            header("Location: customer_support.php");
            exit();
        }
    }

    // Retrieve customer support issues
    $issues_query = "SELECT * FROM issue_mst WHERE customer_id = ? ORDER BY query_date DESC";
    $stmt = $conn->prepare($issues_query);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $issues_result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Support</title>
    <link rel="stylesheet" href="css/support.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <?php include 'header.php'; ?>
    </header>
    
    <div class="container">
        <h2>Customer Support</h2>

        

            <?php if ($unauthorized): ?>
                <p style="text-align: center; font-size: 20px; font-weight: bold; color: red;">
                    Unauthorized Access. Please log in as a Customer.
                </p>
            <?php else: ?>
                <?php if ($issues_result->num_rows > 0): ?>
                    <?php $ticket_number = 1; ?>
                    <?php while ($issue = $issues_result->fetch_assoc()): ?>
                        <div class="existing-issues">
            <h3>My Support Queries</h3>
                        <div class="issue-card">
                            <div class="issue-header">
                                <h4>Support Ticket #<?= $ticket_number ?> (Status: <?= htmlspecialchars($issue['status']) ?>)</h4>
                                <p><em>Submitted on: <?= htmlspecialchars($issue['query_date']) ?></em></p>
                            </div>
                            <div class="issue-body">
                                <p><strong>Query:</strong> <?= htmlspecialchars($issue['query']) ?></p>
                                <p><strong>Response:</strong> <?= $issue['response'] ? htmlspecialchars($issue['response']) : "Pending..." ?></p>
                                <?php if ($issue['response_date']): ?>
                                    <p><em>Responded on: <?= htmlspecialchars($issue['response_date']) ?></em></p>
                                <?php endif; ?>
                                
                                <form method="POST" action="delete_query.php" style="display:inline;">
                                    <input type="hidden" name="issue_id" value="<?= $issue['issue_id'] ?>">
                                    <button type="submit" class="del" onclick="return confirm('Are you sure you want to delete this query?')">Delete</button>
                                </form>
                            </div>
                        </div>
                        <?php $ticket_number++; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="text-align: center; font-size: 16px;">No support queries found.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php if (!$unauthorized): ?>
            <div class="support-form">
                <h3>Submit a New Query</h3>
                <form method="POST">
                    <label for="query">Your Query:</label>
                    <textarea id="query" name="query" placeholder="Describe your issue..." required></textarea>
                    <button type="submit">Submit Query</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2024 Tiffins by Naari. All rights reserved.</p>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.querySelector(".support-form form");
            form.addEventListener("submit", function () {
                setTimeout(() => {
                    form.reset();
                }, 100);
            });
        });
    </script>

</body>
</html>
