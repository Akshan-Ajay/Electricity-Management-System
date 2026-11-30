<?php
session_start();
include_once(__DIR__ . "/../Common/session_check.php");
include_once(__DIR__ . "/../Common/db_connection.php");

// Only Meter Reader
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'MeterReader') {
    header("Location: ../login.php");
    exit();
}

$username = $_SESSION['Username'];

/* ---------------------------------------------------------
   1. Get OfficerID (use SELECT for function)
--------------------------------------------------------- */
$sqlUser = "SELECT dbo.fn_GetMeterReaderID(?) AS UserID";
$stmtUser = sqlsrv_query($conn, $sqlUser, [$username]);
if ($stmtUser === false) die("Error fetching OfficerID: " . print_r(sqlsrv_errors(), true));
$rowUser = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC);
$officerID = $rowUser['UserID'] ?? null;
if (!$officerID) die("Error: OfficerID not found.");

/* ---------------------------------------------------------
   2. Load Tariffs (VIEW)
--------------------------------------------------------- */
$sqlTariffs = "SELECT * FROM dbo.vw_AllTariffs";
$tariffStmt = sqlsrv_query($conn, $sqlTariffs);
if ($tariffStmt === false) die("Error fetching tariffs: " . print_r(sqlsrv_errors(), true));

$tariffs = [];
while ($t = sqlsrv_fetch_array($tariffStmt, SQLSRV_FETCH_ASSOC)) {
    $tariffs[] = $t;
}

/* ---------------------------------------------------------
   3. Load Customers (VIEW)
--------------------------------------------------------- */
$sqlCustomers = "SELECT * FROM dbo.vw_AllCustomersForStatus ORDER BY Name";
$stmtCustomers = sqlsrv_query($conn, $sqlCustomers);
if ($stmtCustomers === false) die("Error fetching customers: " . print_r(sqlsrv_errors(), true));

$accountNumber = '';
$customerName = '';
$previousReading = 0;
$msg = '';

/* ---------------------------------------------------------
   4. Load selected customer
--------------------------------------------------------- */
if(isset($_POST['loadCustomer'])){
    $accountNumber = intval($_POST['accountNumber']);
    $sqlCust = "SELECT * FROM dbo.fn_GetCustomerDetails(?)";
    $stmtCust = sqlsrv_query($conn, $sqlCust, [$accountNumber]);
    if ($stmtCust === false) $msg = "Error loading customer: " . print_r(sqlsrv_errors(), true);
    else {
        $rowCust = sqlsrv_fetch_array($stmtCust, SQLSRV_FETCH_ASSOC);
        $customerName = $rowCust['Name'] ?? '';
        $previousReading = $rowCust['PreviousReading'] ?? 0;
    }
}

/* ---------------------------------------------------------
   5. Submit Reading
--------------------------------------------------------- */
if(isset($_POST['submitReading'])){
    $accountNumber = intval($_POST['accountNumber']);
    $previousReading = floatval($_POST['previousReading']);
    $monthlyUnits = floatval($_POST['monthlyUnits']);

    // Get MeterID (function)
    $sqlMeter = "SELECT dbo.fn_GetMeterID(?) AS MeterID";
    $stmtMeter = sqlsrv_query($conn, $sqlMeter, [$accountNumber]);
    if ($stmtMeter === false) die("Error fetching MeterID: " . print_r(sqlsrv_errors(), true));
    $rowMeter = sqlsrv_fetch_array($stmtMeter, SQLSRV_FETCH_ASSOC);
    $meterID = $rowMeter['MeterID'] ?? null;
    if (!$meterID) die("Error: MeterID not found.");

    $currentReading = $previousReading + $monthlyUnits;

    // Insert reading (procedure)
    $sqlInsert = "{CALL dbo.InsertMeterReading(?,?,?,?,?)}";
    $stmtInsert = sqlsrv_query($conn, $sqlInsert, [$meterID, $monthlyUnits, $previousReading, $currentReading, $officerID]);

    if($stmtInsert){
        // Notification is now handled automatically by trg_NotifyNewMeterReading trigger
        $msg = "✅ Reading saved successfully!";
        $previousReading += $monthlyUnits;
    } else {
        $msg = "❌ Error inserting reading: ".print_r(sqlsrv_errors(), true);
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Meter Entry</title>
    <link rel="stylesheet" href="/ElectricitySystem2/Frontend/Meter_Reader/meter_entry_form.css?v=2">
</head>
<body>
<div class="container">
    <h2>Meter Entry</h2>

    <?php if ($msg) echo "<p>$msg</p>"; ?>

    <form method="post">
        <!-- Customer Dropdown -->
        <label>Select Customer:</label>
        <select name="accountNumber" required>
            <option value="">-- Select Customer --</option>
            <?php while ($row = sqlsrv_fetch_array($stmtCustomers, SQLSRV_FETCH_ASSOC)): ?>
                <option value="<?= $row['AccountNumber'] ?>"
                    <?= ($row['AccountNumber'] == $accountNumber ? 'selected' : '') ?>>
                    <?= htmlspecialchars($row['AccountNumber'] . " - " . $row['Name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button name="loadCustomer">Load Customer</button>

        <?php if ($accountNumber): ?>
            <p>Name: <?= htmlspecialchars($customerName) ?></p>

            <p>
                Previous Reading:
                <input type="number" name="previousReading" id="prevReading" value="<?= $previousReading ?>" readonly>
            </p>

            <p>
                Monthly Units:
                <input type="number" name="monthlyUnits" id="monthlyUnits" step="0.01" required>
            </p>

            <p>Current Reading: <input type="number" id="currentReading" readonly></p>
            <p>Energy Cost (LKR): <input type="number" id="energyCost" readonly></p>
            <p>Fixed Charge (LKR): <input type="number" id="fixedCharge" readonly></p>
            <p>Total Bill (LKR): <input type="number" id="totalBill" readonly></p>

            <button name="submitReading">Save Reading</button>
        <?php endif; ?>
    </form>
</div>

<script>
const prev = parseFloat(document.getElementById('prevReading')?.value || 0);
const unitsInput = document.getElementById('monthlyUnits');
const currentInput = document.getElementById('currentReading');
const energyInput = document.getElementById('energyCost');
const fixedInput = document.getElementById('fixedCharge');
const totalInput = document.getElementById('totalBill');

const tariffs = <?= json_encode($tariffs) ?>;

function updateBill() {
    const units = parseFloat(unitsInput.value) || 0;
    let rate = 0, fixed = 0;

    for (const t of tariffs) {
        const unitTo = t.UnitTo >= 999999 ? Number.MAX_SAFE_INTEGER : t.UnitTo;
        if (units > t.UnitFrom && units <= unitTo) {
            rate = parseFloat(t.Rate);
            fixed = parseFloat(t.FixedCharges);
            break;
        }
    }

    const current = prev + units;
    const energy = units * rate;
    const total = energy + fixed;

    currentInput.value = current.toFixed(2);
    energyInput.value = energy.toFixed(2);
    fixedInput.value = fixed.toFixed(2);
    totalInput.value = total.toFixed(2);
}

unitsInput?.addEventListener('input', updateBill);
</script>
</body>
</html>
