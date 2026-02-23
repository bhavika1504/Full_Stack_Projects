<?php
session_start();
require_once 'db_connection.php';

if ($_SESSION['user_type'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

// Defaults for date filters
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$status = $_GET['status'] ?? '';

// Validate dates
if ($end_date < $start_date) {
    $_SESSION['error'] = "End date cannot be earlier than start date.";
    header("Location: support_report.php");
    exit();
}

// Build the query
$query = "SELECT 
            i.issue_id, 
            CONCAT(c.first_name, ' ', c.last_name) AS customer_name, 
            i.query, 
            i.response, 
            i.status, 
            i.query_date, 
            i.response_date
          FROM issue_mst i
          JOIN customer_reg_mst c ON i.customer_id = c.customer_id";

$conditions = [];
$params = [];
$types = "";

// Filters
if (!empty($start_date)) {
    $conditions[] = "DATE(i.query_date) >= ?";
    $params[] = $start_date;
    $types .= "s";
}
if (!empty($end_date)) {
    $conditions[] = "DATE(i.query_date) <= ?";
    $params[] = $end_date;
    $types .= "s";
}
if (!empty($status)) {
    $conditions[] = "i.status = ?";
    $params[] = $status;
    $types .= "s";
}

// Append conditions
if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY i.query_date DESC";

// Prepare statement
$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$support_data = $result->fetch_all(MYSQLI_ASSOC);

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="support_report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Issue ID', 'Customer Name', 'Query', 'Response', 'Status', 'Query Date', 'Response Date']);

    foreach ($support_data as $row) {
        fputcsv($output, array_values($row));
    }
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Support Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/report.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>
</head>
<body>
<div class="sidebar">
    <?php include 'sidebar.php'; ?>
</div>

<div class="main-content">
    <h1>Support Report</h1>

    <div class="download-buttons">
        <button id="downloadPDF" class="icon-btn"><i class="fa fa-file-pdf"></i></button>
        <button class="icon-btn" onclick="downloadPieChart()">
    <i class="fa fa-chart-pie"></i> <!-- Font Awesome pie chart icon -->
</button>

    </div>

    <form method="GET" class="filters">
        <label>Start Date: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></label>
        <label>End Date: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></label>
        <label>Status:
            <select name="status">
                <option value="">All</option>
                <option value="Resolved" <?= ($status === 'Resolved') ? 'selected' : '' ?>>Resolved</option>
                <option value="Open" <?= ($status === 'Open') ? 'selected' : '' ?>>Open</option>
                <option value="InProgress" <?= ($status === 'In Progress') ? 'selected' : '' ?>>In Progress</option>
            </select>
        </label>
        <button type="submit">Filter</button>
    </form>

    <div class="report-container">
        <div class="table-container">
            <table id="supportTable">
                <thead>
                <tr>
                    <th>Sr No.</th>
                    <th>Customer Name</th>
                    <th>Query</th>
                    <th>Response</th>
                    <th>Status</th>
                    <th>Query Date</th>
                    <th>Response Date</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($support_data)): ?>
                    <tr><td colspan="7">No records found for the selected filters.</td></tr>
                <?php else: ?>
                    <?php $sr=1; foreach ($support_data as $row): ?>
                        <tr>
                            <td><?=$sr++?></td>
                            <td><?= htmlspecialchars($row['customer_name']) ?></td>
                            <td><?= htmlspecialchars($row['query']) ?></td>
                            <td><?= htmlspecialchars($row['response']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td><?= htmlspecialchars($row['query_date']) ?></td>
                            <td><?= htmlspecialchars($row['response_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <button class="back-btn" onclick="window.location.href='reports.php'">Back</button>
</div>

<footer>
    <p>Tiffins By Naari</p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>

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
        doc.text("Customer Support Report", 105, 50, { align: "center" });

        // Reset font and color for table
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);

        doc.autoTable({
            html: '#supportTable',
            startY: 60,
            styles: {
                fontSize: 11,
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


        

        doc.save("support_report.pdf");
    };
});
function downloadPieChart() {
    const resolvedCount = <?= json_encode(array_reduce($support_data, fn($count, $row) => $count + ($row['status'] === 'Resolved' ? 1 : 0), 0)) ?>;
    const openCount = <?= json_encode(array_reduce($support_data, fn($count, $row) => $count + ($row['status'] === 'Open' ? 1 : 0), 0)) ?>;
    const inProgressCount = <?= json_encode(array_reduce($support_data, fn($count, $row) => $count + ($row['status'] === 'In Progress' ? 1 : 0), 0)) ?>;

    // Create offscreen canvas
    const canvas = document.createElement('canvas');
    canvas.width = 600;
    canvas.height = 400;
    const ctx = canvas.getContext('2d');

    // Create the pie chart
    const chart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Resolved', 'Open', 'In Progress'],
            datasets: [{
                data: [resolvedCount, openCount, inProgressCount],
                backgroundColor: ['#4CAF50', '#FFC107', '#2196F3']
            }]
        },
        options: {
            responsive: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom'
                },
                title: {
                    display: true,
                    text: 'Customer Support Status'
                },
                datalabels: {
                    color: '#fff',
                    font: {
                        weight: 'bold',
                        size: 14
                    },
                    formatter: (value, context) => {
                        const total = resolvedCount + openCount + inProgressCount;
                        const percentage = ((value / total) * 100).toFixed(1);
                        return `${value} (${percentage}%)`;
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });

    // Allow time for chart to render
    setTimeout(() => {
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = canvas.width;
        tempCanvas.height = canvas.height;

        const tempCtx = tempCanvas.getContext('2d');
        tempCtx.fillStyle = '#ffffff';
        tempCtx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
        tempCtx.drawImage(canvas, 0, 0);

        // Trigger download
        const link = document.createElement('a');
        link.href = tempCanvas.toDataURL('image/png');
        link.download = 'customer_support_pie_chart.png';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }, 800); // Wait for chart to fully render
}



</script>
</body>
</html>
