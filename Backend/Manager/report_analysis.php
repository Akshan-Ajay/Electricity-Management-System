<?php
session_start();
include_once("../Common/session_check.php");
include_once("../Common/db_connection.php");

// Only Manager
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Manager') {
    header("Location: ../login.php");
    exit();
}

// --- Monthly Revenue ---
$stmtRevenue = sqlsrv_query($conn, "SELECT * FROM dbo.vw_MonthlyRevenue ORDER BY [Month] ASC");
$months = $revenue = $allRevenue = [];
if ($stmtRevenue !== false) {
    while ($row = sqlsrv_fetch_array($stmtRevenue, SQLSRV_FETCH_ASSOC)) {
        $months[] = $row['Month'];
        $revenue[] = $row['RevenueCollected'];
        $allRevenue[] = $row;
    }
}

// --- Defaulters ---
$stmtDefaulters = sqlsrv_query($conn, "SELECT * FROM dbo.vw_Defaulters ORDER BY Balance DESC");
$allDefaulters = [];
if ($stmtDefaulters !== false) {
    while ($row = sqlsrv_fetch_array($stmtDefaulters, SQLSRV_FETCH_ASSOC)) {
        $allDefaulters[] = $row;
    }
}
$topDefaulters = array_slice($allDefaulters, 0, 5);

// --- Customer Usage ---
$stmtUsage = sqlsrv_query($conn, "SELECT * FROM dbo.vw_CustomerUsage ORDER BY Units DESC");
$allUsage = [];
if ($stmtUsage !== false) {
    while ($row = sqlsrv_fetch_array($stmtUsage, SQLSRV_FETCH_ASSOC)) {
        $allUsage[] = $row;
    }
}
$topUsage = array_slice($allUsage, 0, 5);

// --- Summary ---
$stmtSummary = sqlsrv_query($conn, "SELECT * FROM dbo.vw_DigitalSummary");
$summary = sqlsrv_fetch_array($stmtSummary, SQLSRV_FETCH_ASSOC);
$totalRevenue = $summary['TotalRevenue'] ?? 0;
$totalDefaulters = $summary['TotalDefaulters'] ?? 0;
$totalUnits = $summary['TotalUnits'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manager - Digital Analysis</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/managerview/analysis.css?v=2">
</head>
<body>

<h2>Digital Analysis Dashboard</h2>

<div class="summary">
    <div><strong>Total Revenue:</strong><br>LKR <?= number_format($totalRevenue,2) ?></div>
    <div><strong>Defaulters:</strong><br><?= $totalDefaulters ?></div>
    <div><strong>Total Units:</strong><br><?= number_format($totalUnits) ?></div>
</div>

<div class="grid-container">
    <!-- Monthly Revenue -->
    <div class="card">
        <h3>Monthly Revenue Trend</h3>
        <canvas id="revenueChart" width="400" height="300"></canvas>
        <table>
            <tr><th>Month</th><th>Revenue (LKR)</th></tr>
            <?php if (!empty($allRevenue)): ?>
                <?php foreach($allRevenue as $r): ?>
                    <tr><td><?= htmlspecialchars($r['Month']) ?></td><td><?= number_format($r['RevenueCollected'],2) ?></td></tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2">No revenue data available</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- Top Defaulters -->
    <div class="card">
        <h3>Top 5 Defaulters</h3>
        <canvas id="defaulterChart" width="400" height="300"></canvas>
        <table>
            <tr><th>Customer Name</th><th>Balance (LKR)</th></tr>
            <?php if (!empty($allDefaulters)): ?>
                <?php foreach($allDefaulters as $d): ?>
                    <tr class="<?= in_array($d, $topDefaulters, true) ? '' : 'defaulter' ?>">
                        <td><?= htmlspecialchars($d['Name']) ?></td>
                        <td><?= number_format($d['Balance'],2) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2">No defaulter data available</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- Top Customer Usage -->
    <div class="card">
        <h3>Top 5 Customers by Usage</h3>
        <canvas id="usageChart" width="400" height="300"></canvas>
        <table>
            <tr><th>Customer Name</th><th>Units Consumed</th></tr>
            <?php if (!empty($allUsage)): ?>
                <?php foreach($allUsage as $u): ?>
                    <tr><td><?= htmlspecialchars($u['Name']) ?></td><td><?= number_format($u['Units'],2) ?></td></tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2">No usage data available</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<a class="back" href="manager_dashboard.php">← Back to Dashboard</a>

<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{ 
            label:'Revenue (LKR)', 
            data: <?= json_encode($revenue) ?>, 
            borderColor:'rgb(75,192,192)', 
            backgroundColor:'rgba(75,192,192,0.2)', 
            fill:true, 
            tension:0.3 
        }]
    },
    options: { responsive:true, plugins:{ tooltip:{ mode:'index', intersect:false } }, scales:{ y:{ beginAtZero:true } } }
});

new Chart(document.getElementById('defaulterChart'), {
    type:'bar',
    data:{
        labels:<?= json_encode(array_column($topDefaulters,'Name')) ?>,
        datasets:[{
            label:'Balance (LKR)',
            data:<?= json_encode(array_column($topDefaulters,'Balance')) ?>,
            backgroundColor:'rgba(255,99,132,0.7)'
        }]
    },
    options:{ responsive:true, scales:{ y:{ beginAtZero:true } } }
});

new Chart(document.getElementById('usageChart'), {
    type:'bar',
    data:{
        labels:<?= json_encode(array_column($topUsage,'Name')) ?>,
        datasets:[{
            label:'Units Consumed',
            data:<?= json_encode(array_column($topUsage,'Units')) ?>,
            backgroundColor:'rgba(54,162,235,0.7)'
        }]
    },
    options:{ responsive:true, scales:{ y:{ beginAtZero:true } } }
});
</script>

</body>
</html>
