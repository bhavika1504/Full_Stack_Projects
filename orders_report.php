<?php
session_start();
require_once 'db_connection.php';

if ($_SESSION['user_type'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$time_filter = $_GET['time_filter'] ?? '';

// Adjust date range based on time filter
switch ($time_filter) {
    case 'weekly':
        $start_date = date('Y-m-d', strtotime('-1 week'));
        break;
    case 'monthly':
        $start_date = date('Y-m-01');
        break;
    case 'quarterly':
        $current_month = date('n');
        $start_month = floor(($current_month - 1) / 3) * 3 + 1;
        $start_date = date('Y') . '-' . str_pad($start_month, 2, '0', STR_PAD_LEFT) . '-01';
        break;
    case 'yearly':
        $start_date = date('Y-01-01');
        break;
}

$query = "SELECT 
            CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
            o.status, 
            o.order_date,
            p.transaction_id,
            o.total_price, 
            p.payment_mode
          FROM order_mst o
          JOIN customer_reg_mst c ON o.customer_id = c.customer_id
          JOIN payment_mst p ON o.order_id = p.order_id
          WHERE 1=1";

$conditions = [];
$params = [];
$types = "";

if (!empty($start_date)) {
    $conditions[] = "DATE(o.order_date) >= ?";
    $params[] = $start_date;
    $types .= "s";
}
if (!empty($end_date)) {
    $conditions[] = "DATE(o.order_date) <= ?";
    $params[] = $end_date;
    $types .= "s";
}

if ($conditions) {
    $query .= " AND " . implode(" AND ", $conditions);
}

$query .= " ORDER BY o.order_date DESC";

$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$order_data = $result->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="orders_report.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Sr No.', 'Customer', 'Order Date', 'Transaction ID', 'Payment Mode', 'Status', 'Total (Rs.)']);

    $sr = 1;
    foreach ($order_data as $row) {
        fputcsv($output, [
            $sr++, $row['customer_name'], $row['order_date'],
            $row['transaction_id'], $row['payment_mode'], $row['status'], $row['total_price']
        ]);
    }
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders Report</title>
    <link rel="stylesheet" href="css/report.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

<div class="sidebar">
    <?php include 'sidebar.php'; ?>
</div>

<div class="main-content">
    <h1>Orders Report</h1>

    <div class="download-buttons">
        <button class="icon-btn" id="downloadPDF" title="Download PDF">
            <i class="fa fa-file-pdf"></i>
        </button>
        <button class="icon-btn" onclick="downloadCSV()" title="Download CSV">
            <i class="fa fa-file-excel"></i>
        </button>
    </div>

    <form method="GET" class="filters">
        <label>Start Date: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></label>
        <label>End Date: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></label>
        <button type="submit">Filter</button>
    </form>

    <div class="report-container">
        <div class="table-container">
            <table id="ordersTable">
                <thead>
                    <tr>
                        <th>Sr No.</th>
                        <th>Customer</th>
                        <th>Order Date</th>
                        <th>Transaction ID</th>
                        <th>Payment Mode</th>
                        <th>Status</th>
                        <th>Total (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                <?php $sr = 1; foreach ($order_data as $row): ?>
                    <tr>
                        <td><?= $sr++ ?></td>
                        <td><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td><?= htmlspecialchars($row['order_date']) ?></td>
                        <td><?= htmlspecialchars($row['transaction_id']) ?></td>
                        <td><?= htmlspecialchars($row['payment_mode']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>Rs.<?= number_format($row['total_price'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <button class="back-btn" onclick="window.location.href='reports.php'">Back</button>
</div>

<footer>
    <p>Tiffins By Naari</p>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>

<script>
document.getElementById('downloadPDF').addEventListener('click', function () {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const logo = new Image();
    logo.src = 'images/logo.png';

    logo.onload = function () {
        doc.addImage(logo, 'PNG', 10, 10, 30, 30);

        doc.setFontSize(10);
        doc.text("Tiffins By Naari", 200, 15, { align: "right" });
        doc.text("+91 8320178501", 200, 20, { align: "right" });
        doc.text("tiffinsbynaari@gmail.com", 200, 25, { align: "right" });
        doc.text("D-603, Titanium City Center, Ahmedabad, Gujarat, India", 200, 30, { align: "right" });

        const now = new Date();
        const formattedDate = now.toLocaleString();
        const today = now.toLocaleDateString();

        doc.text(today, 200, 35, { align: "right" });

        doc.setFont("helvetica", "bold");
        doc.setFontSize(20);
        doc.setTextColor(219, 0, 102);
        doc.text("Orders Report", 105, 50, { align: "center" });

        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);

        doc.autoTable({
            html: '#ordersTable',
            startY: 60,
            styles: {
                fontSize: 10,
                cellPadding: 4,
            },
            headStyles: {
                fillColor: [219, 0, 102],
                textColor: [255, 255, 255],
                halign: 'center',
            },
            alternateRowStyles: {
                fillColor: [252, 228, 236],
            },
            columnStyles: {
                0: { halign: 'center' },
                1: { halign: 'left' },
                2: { halign: 'center' },
                3: { halign: 'center' },
                4: { halign: 'center' },
                5: { halign: 'center' },
                6: { halign: 'right' },
            },
            didDrawPage: function (data) {
        const pageHeight = doc.internal.pageSize.height || doc.internal.pageSize.getHeight();

        // Footer: Generated on timestamp
        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text(`Generated on: ${formattedDate}`, data.settings.margin.left, pageHeight - 10);
    }
});


        doc.save("orders_report.pdf");
    };
});

function downloadCSV() {
    window.location.href = 'orders_report.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&export=csv';
}
</script>

</body>
</html>
