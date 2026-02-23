<?php
include 'db_connection.php'; 

$query = "SELECT 
            i.issue_id, 
            c.first_name, 
            c.last_name, 
            i.query, 
            i.query_date, 
            i.status, 
            IFNULL(i.response, '--') AS response,
            IFNULL(i.response_date, '--') AS response_date 
          FROM issue_mst i
          JOIN CUSTOMER_REG_MST c ON i.customer_id = c.customer_id";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customer Support</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/manage_cust_serv.css">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="container">
            <h1>Manage Customer Support</h1>

            <table class="support-table">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Issue</th>
                        <th>Issue Date</th>
                        <th>Status</th>
                        <th>Response</th>
                        <th>Response Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                            <td><?php echo $row['query']; ?></td>
                            <td><?php echo date("d-m-Y", strtotime($row['query_date'])); ?></td>
                            <td><?php echo $row['status']; ?></td>
                            <td><?php echo $row['response']; ?></td>
                            <td><?php echo $row['response_date']; ?></td>
                            <td>
                                <a href="resolve_ticket.php?issue_id=<?php echo $row['issue_id']; ?>" class="action-btn resolve-btn">Resolve</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>Tiffins By Naari</p>
    </footer>
</body>
</html>
