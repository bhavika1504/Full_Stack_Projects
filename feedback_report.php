<?php
session_start();
require_once 'db_connection.php';

if ($_SESSION['user_type'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$rating = $_GET['rating'] ?? '';

if ($end_date < $start_date) {
    $_SESSION['error'] = "End date cannot be earlier than start date.";
    header("Location: feedback_report.php");
    exit();
}

$query = "SELECT 
            CONCAT(c.first_name, ' ', c.last_name) AS customer_name, 
            f.comments, 
            f.rating, 
            f.feedback_date
          FROM feedback_mst f
          JOIN customer_reg_mst c ON f.customer_id = c.customer_id";

$conditions = [];
$params = [];
$types = "";

if (!empty($start_date)) {
    $conditions[] = "DATE(f.feedback_date) >= ?";
    $params[] = $start_date;
    $types .= "s";
}
if (!empty($end_date)) {
    $conditions[] = "DATE(f.feedback_date) <= ?";
    $params[] = $end_date;
    $types .= "s";
}
if (!empty($rating)) {
    $conditions[] = "f.rating = ?";
    $params[] = $rating;
    $types .= "i";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY f.feedback_date DESC";

$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$feedback_data = $result->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="feedback_report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Customer Name', 'Feedback', 'Rating', 'Date']);

    foreach ($feedback_data as $row) {
        fputcsv($output, [$row['customer_name'], $row['comments'], $row['rating'], $row['feedback_date']]);
    }
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Report</title>
    <link rel="stylesheet" href="css/report.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>
<div class="sidebar">
    <?php include 'sidebar.php'; ?>
</div>

<div class="main-content">
    <h1>Feedback Report</h1>

    <div class="download-buttons">
        <button class="icon-btn" id="downloadPDF"><i class="fa fa-file-pdf"></i></button>
        <button class="icon-btn" id="downloadPieChart"><i class="fa fa-chart-pie"></i></button>
    </div>

    <form method="GET" class="filters">
        <label>Start Date: <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>"></label>
        <label>End Date: <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>"></label>
        <label>Rating:
            <select name="rating">
                <option value="">All</option>
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <option value="<?= $i ?>" <?= ($rating == (string)$i) ? 'selected' : '' ?>><?= $i ?> Star<?= $i > 1 ? 's' : '' ?></option>
                <?php endfor; ?>
            </select>
        </label>
        <button type="submit">Filter</button>
    </form>

    <div class="report-container">
        <div class="table-container">
            <table id="feedbackTable">
                <tr>
                    <th>Sr No.</th>
                    <th>Customer Name</th>
                    <th>Feedback</th>
                    <th>Rating</th>
                    <th>Date</th>
                </tr>
                <?php $sr=1; foreach ($feedback_data as $row): ?>
                    <tr>
                        <td><?= $sr++ ?></td>
                        <td><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td><?= htmlspecialchars($row['comments']) ?></td>
                        <td><?= htmlspecialchars($row['rating']) ?></td>
                        <td><?= htmlspecialchars($row['feedback_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div id="chartWrapper" style="display: none; max-width: 500px; margin: 20px auto;">
            <canvas id="feedbackChart"></canvas>
        </div>
    </div>

    <button class="back-btn" onclick="window.location.href='reports.php'">Back</button>
</div>

<footer>
    <p>Tiffins By Naari</p>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.23/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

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
        doc.text("Feedback Report", 105, 50, { align: "center" });

        // Reset font and color for table
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);

        doc.autoTable({
            html: '#feedbackTable',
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

        doc.save("feedback_report.pdf");
    };
});


// Inside <script> tag (replace your existing pie chart function with this)

document.getElementById('downloadPieChart').addEventListener('click', function () {
    const canvas = document.getElementById('feedbackChart');
    const ctx = canvas.getContext('2d');

    const ratings = [0, 0, 0, 0, 0]; // index 0 = 1 star, ..., index 4 = 5 star

    <?php foreach ($feedback_data as $row): ?>
        ratings[<?= $row['rating'] - 1 ?>]++;
    <?php endforeach; ?>

    if (window.feedbackChart instanceof Chart) {
        window.feedbackChart.destroy();
    }

    const chartWrapper = document.getElementById('chartWrapper');
    chartWrapper.style.display = 'block';

    window.feedbackChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['1★', '2★', '3★', '4★', '5★'],
            datasets: [{
                data: ratings,
                backgroundColor: ['#ff9999', '#ffcc99', '#ffff99', '#ccff99', '#99ffcc']
            }]
        },
        options: {
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom'
                },
                title: {
                    display: true,
                    text: 'Feedback Ratings Distribution'
                },
                datalabels: {
                    color: '#000',
                    font: {
                        weight: 'bold'
                    },
                    formatter: (value, context) => value
                }
            }
        },
        plugins: [ChartDataLabels]
    });

    // Wait until the chart is rendered
    setTimeout(() => {
        const tempCanvas = document.createElement('canvas');
        const tempCtx = tempCanvas.getContext('2d');

        tempCanvas.width = canvas.width;
        tempCanvas.height = canvas.height;

        // Set white background
        tempCtx.fillStyle = '#ffffff';
        tempCtx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);

        // Draw chart image onto white background
        tempCtx.drawImage(canvas, 0, 0);

        const link = document.createElement('a');
        link.href = tempCanvas.toDataURL('image/png');
        link.download = 'feedback_ratings_pie_chart.png';
        link.click();

        chartWrapper.style.display = 'none';
    }, 800);
});





</script>

</body>
</html>