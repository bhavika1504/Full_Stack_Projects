<?php
session_start();
require_once 'db_connection.php';

if ($_SESSION['user_type'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$menu_id = $_GET['menu_id'] ?? '';

if ($end_date < $start_date) {
    $_SESSION['error'] = "End date cannot be earlier than start date.";
    header("Location: sales_report.php");
    exit();
}

$query = "SELECT 
            m.menu_name, 
            CONCAT(p.first_name, ' ', p.last_name) AS provider_name, 
            SUM(od.quantity) AS quantity_sold, 
            SUM(od.quantity * od.price) AS total_sales
          FROM order_items_tbl od
          JOIN menu_mst m ON od.menu_id = m.menu_id
          JOIN service_provider_reg_mst p ON m.provider_id = p.provider_id
          JOIN order_mst o ON od.order_id = o.order_id
          WHERE o.status = 'Completed'";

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
if (!empty($menu_id)) {
    $conditions[] = "m.menu_id = ?";
    $params[] = $menu_id;
    $types .= "i";
}

if ($conditions) {
    $query .= " AND " . implode(" AND ", $conditions);
}

$query .= " GROUP BY m.menu_name, provider_name ORDER BY quantity_sold DESC";

$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$sales_data = $result->fetch_all(MYSQLI_ASSOC);

$menu_result = $conn->query("SELECT menu_id, menu_name FROM menu_mst");
$menu_items = $menu_result->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="sales_report.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Sr No.', 'Menu Item', 'Provider', 'Quantity Sold', 'Total Sales (Rs.)']);

    $stmt = $conn->prepare($query);
    if ($types) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $csv_result = $stmt->get_result();

    $sr_no = 1;
    while ($row = $csv_result->fetch_assoc()) {
        fputcsv($output, [$sr_no++, $row['menu_name'], $row['provider_name'], $row['quantity_sold'], $row['total_sales']]);
    }

    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/report.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

<div class="sidebar">
    <?php include 'sidebar.php'; ?>
</div>

<div class="main-content">
    <h1>Sales Report</h1>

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
        <label>Menu Item:
            <select name="menu_id">
                <option value="">All</option>
                <?php foreach ($menu_items as $item): ?>
                    <option value="<?= $item['menu_id'] ?>" <?= ($menu_id == $item['menu_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item['menu_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Filter</button>
    </form>

    <div class="report-container">
        <div class="table-container">
            <table id="salesTable">
                <thead>
                    <tr>
                        <th>Sr No.</th>
                        <th>Menu Item</th>
                        <th>Provider</th>
                        <th>Quantity Sold</th>
                        <th>Total Sales (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                <?php $sr = 1; foreach ($sales_data as $row): ?>
                    <tr>
                        <td><?= $sr++ ?></td>
                        <td><?= htmlspecialchars($row['menu_name']) ?></td>
                        <td><?= htmlspecialchars($row['provider_name']) ?></td>
                        <td><?= htmlspecialchars($row['quantity_sold']) ?></td>
                        <td>Rs.<?= number_format($row['total_sales'], 2) ?></td>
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
        doc.text("D-603, Titanium City Center,Ahmedabad,Gujarat, India", 200, 30, { align: "right" });

        // Format today's date
        const now = new Date();
        const formattedDate = now.toLocaleString(); // Date + time
        const today = now.toLocaleDateString();     // Just date

        doc.text(today, 200, 35, { align: "right" });
        doc.setFont("helvetica", "bold");

        doc.setFontSize(30);
        doc.setTextColor(219, 0, 102);
        doc.text("Sales Report", 105, 50, { align: "center" });

        // Reset font and color for table
        doc.setFontSize(15);
        doc.setTextColor(0, 0, 0);

        doc.autoTable({
    html: '#salesTable',
    startY: 60,
    styles: {
        fontSize: 15,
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
        1: { halign: 'center' },
        2: { halign: 'left' },
        3: { halign: 'center' },
        4: { halign: 'right' },
    },
    didDrawPage: function (data) {
        const pageHeight = doc.internal.pageSize.height || doc.internal.pageSize.getHeight();

        // Footer: Generated on timestamp
        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text(`Generated on: ${formattedDate}`, data.settings.margin.left, pageHeight - 10);
    }
});

        // doc.setFontSize(10);
        // doc.setTextColor(100);
        // doc.text(`Generated on: ${formattedDate}`, 10, doc.internal.pageSize.height - 10);

        doc.save("sales_report.pdf");
    };
});


function downloadCSV() {
    window.location.href = 'sales_report.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&menu_id=<?= $menu_id ?>&export=csv';
}
</script>

</body>
</html>
