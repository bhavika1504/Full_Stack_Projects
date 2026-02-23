<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION["provider_id"])) {
    die("Provider ID not set. Please log in.");
}

$providerId = $_SESSION["provider_id"];

$query = "
    SELECT 
        o.order_id, 
        CONCAT(c.first_name,' ',c.last_name) AS customer_name, 
        CONCAT(a.street, ', ', city.city_name, ', ', state.state_name, ', ', country.country_name, ' - ', a.postal_code) AS full_address, 
        o.order_date, 
        o.total_price, 
        o.status  
    FROM order_mst o
    JOIN customer_reg_mst c ON o.customer_id = c.customer_id
    JOIN address_table a ON c.address_id = a.address_id
    JOIN city_table city ON a.city_id = city.city_id
    JOIN state_table state ON state.state_id = city.state_id
    JOIN country_table country ON country.country_id = state.country_id
    WHERE o.order_id IN (
        SELECT DISTINCT oi.order_id
        FROM order_items_tbl oi
        JOIN menu_mst m ON oi.menu_id = m.menu_id
        WHERE m.provider_id = ?
    )
    ORDER BY o.order_date DESC;
";


$stmt = $conn->prepare($query);
$stmt->bind_param("i", $providerId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manage_orders.css">
</head>
<body>
    <?php include 'sidebar_sp.php'; ?>

    <div class="container">
        <h1>Manage Orders</h1>

        <table class="orders-table">
            <thead>
                <tr>
  
                    <th>Customer Name</th>
                    <th>Address</th>
                    <th>Order Date</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr id="order-<?= $row['order_id']; ?>">

                        <td><?= htmlspecialchars($row['customer_name']); ?></td>
                        <td><?= htmlspecialchars($row['full_address']); ?></td>
                        <td><?= date("d/m/Y", strtotime($row['order_date'])); ?></td>
                        <td>Rs. <?= number_format($row['total_price'], 2); ?></td>
                        <td class="status"><?= htmlspecialchars($row['status']); ?></td>
                        <td>
                            <a href="view_orders.php?order_id=<?= $row['order_id']; ?>" class="action-btn view-btn">View</a>

                            <?php if ($row['status'] === 'Pending') { ?>
                                <button class="action-btn confirm-btn" onclick="updateStatus(<?= $row['order_id']; ?>, 'InProgress')">Confirm</button>
                            <?php } ?>

                            <?php if ($row['status'] === 'InProgress') { ?>
                                <button class="action-btn complete-btn" onclick="updateStatus(<?= $row['order_id']; ?>, 'Completed')">Complete</button>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <footer>
        <p>Tiffins By Naari</p>
    </footer>

    <script>
    function updateStatus(orderId, newStatus) {
    if (!confirm("Are you sure you want to mark this order as " + newStatus + "?")) return;

    let formData = new FormData();
    formData.append("order_id", orderId);
    formData.append("status", newStatus);

    fetch("update_order_status.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if (data.trim() === "success") {
            let statusCell = document.querySelector("#order-" + orderId + " .status");
            if (statusCell) {
                statusCell.innerText = newStatus; // Update text without reload
            }
            // Hide buttons based on new status
            let confirmBtn = document.querySelector("#order-" + orderId + " .confirm-btn");
            let completeBtn = document.querySelector("#order-" + orderId + " .complete-btn");

            if (newStatus === "InProgress") {
                if (confirmBtn) confirmBtn.style.display = "none";
                if (completeBtn) completeBtn.style.display = "inline-block";
            } else if (newStatus === "Completed") {
                if (completeBtn) completeBtn.style.display = "none";
            }
        } else {
            alert("Failed to update order status!");
        }
    })
    .catch(error => console.error("Error:", error));
}

    </script>

</body>
</html>
