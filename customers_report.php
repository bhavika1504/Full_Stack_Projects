<?php
session_start();
require_once 'db_connection.php';

if ($_SESSION['user_type'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

if ($end_date < $start_date) {
    $_SESSION['error'] = "End date cannot be earlier than start date.";
    header("Location: customer_report.php");
    exit();
}

$query = "SELECT CONCAT(first_name, ' ', last_name) AS full_name, email, phone, created_at 
          FROM customer_reg_mst WHERE DATE(created_at) BETWEEN ? AND ? ORDER BY created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();
$customers = $result->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="customer_report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Sr. No.', 'Full Name', 'Email', 'Phone', 'Registration Date']);
    $sr = 1;
    foreach ($customers as $row) {
        fputcsv($output, [$sr++, $row['full_name'], $row['email'], $row['phone'], $row['created_at']]);
    }
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Report</title>
    <link rel="stylesheet" href="css/report.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>
</head>
<body>
<div class="sidebar">
    <?php include 'sidebar.php'; ?>
</div>

<div class="main-content">
    <h1>Customer Report</h1>
    <div class="download-buttons">
        <button class="icon-btn" id="downloadPDF"><i class="fa fa-file-pdf"></i></button>
        <button class="icon-btn" onclick="downloadCSV()"><i class="fa fa-file-excel"></i></button>
    </div>

    <form method="GET" class="filters">
        <label>Start Date: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></label>
        <label>End Date: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></label>
        <button type="submit">Filter</button>
    </form>

    <div class="report-container">
        <div class="table-container">
            <table id="customerTable">
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sr = 1; foreach ($customers as $row): ?>
                        <tr>
                            <td><?= $sr++ ?></td>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <button class="back-btn" onclick="window.location.href='reports.php'">Back</button>
</div>

<footer><p>Tiffins By Naari</p></footer>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById('downloadPDF').addEventListener('click', function () {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Add Logo
        const img = new Image();
        img.src = 'images/logo.png';
        img.onload = function () {
            doc.addImage(img, 'PNG', 10, 10, 30, 30);

            // Header Right Text
            doc.setFontSize(10);
            doc.text("Tiffins By Naari", 140, 10);
            doc.text("+91 8320178501", 140, 15);
            doc.text("tiffinsbynaari@gmail.com", 140, 20);
            doc.text("D-603, Titanium City Center,\nAhmedabad, Gujarat, India", 140, 25);
            doc.text(new Date().toLocaleDateString(), 140, 35);
            const now = new Date();
            const formattedDate = now.toLocaleString(); // Date + time
            const today = now.toLocaleDateString(); 
            doc.setFont("helvetica", "bold");
            doc.setFontSize(20);
        doc.setTextColor(219, 0, 102);
        doc.text("Customers Report", 105, 50, { align: "center" });

            // Prepare Table
            const tableData = [];
            const headers = [['Sr. No.', 'Full Name', 'Email', 'Phone', 'Registration Date']];
            const rows = [...document.querySelectorAll("#customerTable tbody tr")];

            rows.forEach((row, index) => {
                const cells = row.querySelectorAll("td");
                const rowData = [
                    index + 1,
                    cells[1].innerText,
                    cells[2].innerText,
                    cells[3].innerText,
                    cells[4].innerText
                ];
                tableData.push(rowData);
            });

            doc.autoTable({
                startY: 60,
                head: headers,
                body: tableData,
                theme: 'grid',
                styles: {
                    fontSize: 15,
                    cellPadding: 3
                },
                headStyles: {
                    fillColor: [200, 0, 100],
                    textColor: [255, 255, 255],
                    fontStyle: 'bold'
                },
                
                alternateRowStyles: { fillColor: [255, 240, 245] },
                didDrawPage: function (data) {
        const pageHeight = doc.internal.pageSize.height || doc.internal.pageSize.getHeight();

        // Footer: Generated on timestamp
        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text(`Generated on: ${formattedDate}`, data.settings.margin.left, pageHeight - 10);
    }
            });
           
            doc.save("customer_report.pdf");
        };

        img.onerror = function () {
            alert("Logo could not be loaded.");
        };
    });
});

function downloadCSV() {
    window.location.href = 'customers_report.php?start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&export=csv';
}
</script>
</body>
</html>
