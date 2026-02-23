<?php
include 'db_connection.php'; 

$issue_id = isset($_GET['issue_id']) ? $_GET['issue_id'] : '';

if (!$issue_id) {
    die("No Issue ID Provided.");
}

// Fetch issue details
$query = "SELECT customer_id, query, status, query_date, response, response_date FROM issue_mst WHERE issue_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $issue_id);
$stmt->execute();
$result = $stmt->get_result();
$issue = $result->fetch_assoc();

if (!$issue) {
    die("Invalid Issue ID.");
}

// Fetch customer name
$customer_query = "SELECT CONCAT(first_name,' ',last_name) as customer_name FROM customer_reg_mst WHERE customer_id = ?";
$stmt2 = $conn->prepare($customer_query);
$stmt2->bind_param("i", $issue['customer_id']);
$stmt2->execute();
$result2 = $stmt2->get_result();
$customer = $result2->fetch_assoc();

$customer_name = $customer['customer_name'] ?? 'Unknown';
$query_text = $issue['query'];
$query_date = $issue['query_date'];
$current_date = date('Y-m-d H:i:s'); // Set response date to current date-time

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $response = $_POST['response'];

    // Update issue with response
    $update_query = "UPDATE issue_mst SET response = ?, response_date = ?, status = 'Resolved' WHERE issue_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssi", $response, $current_date, $issue_id);

    if ($stmt->execute()) {
        echo "<script>alert('Response Submitted Successfully!'); window.location.href='manage_customer_support.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error Submitting Response!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resolve Issue</title>
    <link rel="stylesheet" href="css/resolve_ticket.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="container">
            <h1>Resolve Customer Issue</h1>

            <form action="" method="POST">
                <input type="hidden" name="issue_id" value="<?php echo $issue_id; ?>">

                <div>
                    <label for="customer_name">Customer Name:</label>
                    <input type="text" id="customer_name" value="<?php echo htmlspecialchars($customer_name); ?>" readonly>
                </div>

                <div>
                    <label for="query">Query:</label>
                    <textarea id="query" readonly><?php echo htmlspecialchars($query_text); ?></textarea>
                </div>

                <div>
                    <label for="query_date">Query Date:</label>
                    <input type="text" id="query_date" value="<?php echo htmlspecialchars($query_date); ?>" readonly>
                </div>

                <div>
                    <label for="response">Response:</label>
                    <textarea id="response" name="response" required></textarea>
                </div>

                <div>
                    <label for="response_date">Response Date:</label>
                    <input type="text" id="response_date" value="<?php echo $current_date; ?>" readonly>
                </div>

                <div>
                    <button type="submit">Submit Response</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
