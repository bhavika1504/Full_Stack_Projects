<?php
session_start();
require_once 'db_connection.php';

if ($_SESSION['user_type'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$subscription_type = $_GET['subscription_type'] ?? '';

if ($end_date < $start_date) {
    $_SESSION['error'] = "End date cannot be earlier than start date.";
    header("Location: subscription_report.php");
    exit();
}

$query = "SELECT 
            CONCAT(c.first_name, ' ', c.last_name) AS customer_name, 
            su.subscription_type, 
            COUNT(v.vacation_id) AS total_vacations,
            s.status, 
            SUM(su.price) AS total_paid
          FROM subscription_mst s
          JOIN customer_reg_mst c ON s.customer_id = c.customer_id
          LEFT JOIN vacation_mode_tbl v ON s.subscription_id = v.subscription_id
          JOIN subscription_type_tbl su ON su.subscription_type_id = s.subscription_type_id";

$conditions = [];
$params = [];
$types = "";

if (!empty($start_date)) {
    $conditions[] = "DATE(s.start_date) >= ?";
    $params[] = $start_date;
    $types .= "s";
}
if (!empty($end_date)) {
    $conditions[] = "DATE(s.end_date) <= ?";
    $params[] = $end_date;
    $types .= "s";
}
if (!empty($subscription_type)) {
    $conditions[] = "su.subscription_type = ?";
    $params[] = $subscription_type;
    $types .= "s";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " GROUP BY c.customer_id, su.subscription_type, s.status ORDER BY total_paid DESC";

$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$subscription_data = $result->fetch_all(MYSQLI_ASSOC);

$subscription_result = $conn->query("SELECT DISTINCT subscription_type FROM subscription_type_tbl");
$subscription_types = $subscription_result->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="subscription_report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['SR. NO.', 'Customer Name', 'Subscription Type', 'Total Vacations', 'Status', 'Total Paid (Rs.)']);

    $stmt = $conn->prepare($query);
    if ($types) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $csv_result = $stmt->get_result();
    $sr_no = 1;
    while ($row = $csv_result->fetch_assoc()) {
        fputcsv($output, [$sr_no++, $row['customer_name'], $row['subscription_type'], $row['total_vacations'], $row['status'], $row['total_paid']]);
    }

    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subscription Report</title>
    <link rel="stylesheet" href="css/report.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>
</head>
<body>

<div class="sidebar">
    <?php include 'sidebar.php'; ?>
</div>

<div class="main-content">
    <h1>Subscription Report</h1>

    <div class="download-buttons">
        <button class="icon-btn" id="downloadPDF"><i class="fa fa-file-pdf"></i></button>
        <button class="icon-btn" onclick="downloadCSV()"><i class="fa fa-file-excel"></i></button>
    </div>

    <form method="GET" class="filters">
        <label>Start Date: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></label>
        <label>End Date: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></label>
        <label>Subscription Type:
            <select name="subscription_type">
                <option value="">All</option>
                <?php foreach ($subscription_types as $type): ?>
                    <option value="<?= $type['subscription_type'] ?>" <?= ($subscription_type == $type['subscription_type']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($type['subscription_type']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Filter</button>
    </form>

    <div class="report-container">
        <div class="table-container">
            <table id="subTable">
                <thead>
                    <tr>
                        <th>SR. NO.</th>
                        <th>Customer Name</th>
                        <th>Subscription Type[LAST USED]</th>
                        <th>Total Vacations</th>
                        <th>Status</th>
                        <th>Total Paid (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                <?php $sr_no = 1; ?>
                <?php foreach ($subscription_data as $row): ?>
                    <tr>
                        <td><?= $sr_no++ ?></td>
                        <td><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td><?= htmlspecialchars($row['subscription_type']) ?></td>
                        <td><?= htmlspecialchars($row['total_vacations']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td>Rs.<?= number_format($row['total_paid'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <button class="back-btn" onclick="window.location.href='reports.php'">Back</button>
</div>

<footer><p>Tiffins By Naari</p></footer>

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

        doc.setFontSize(20);
        doc.setTextColor(219, 0, 102);
        doc.text("Subscription Report", 105, 50, { align: "center" });

        // Reset font and color for table
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);

        doc.autoTable({
            html: '#subTable',
            startY: 60,
            styles: {
                fontSize: 12,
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
                0: { halign: 'center' }, // Sr No.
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

        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text(`Generated on: ${formattedDate}`, 10, doc.internal.pageSize.height - 10);

        doc.save("subscription_report.pdf");
    };
});

function downloadCSV() {
    window.location.href = 'subscriptions_report.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&subscription_type=<?= $subscription_type ?>&export=csv';
}
</script>

</body>
</html>
