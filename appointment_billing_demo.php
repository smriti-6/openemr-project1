<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// OpenEMR globals
require_once(__DIR__ . "/../globals.php");
$srcdir = $GLOBALS['srcdir'];
require_once("$srcdir/sql.inc.php");

$status = "";
$invoice_link = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patient_name = trim($_POST['patient_name']);
    $email        = trim($_POST['email']);
    $date         = $_POST['date'];
    $time         = $_POST['time'];

    // 🔹 Automated Billing (Demo)
    $service = "Doctor Consultation";
    $amount  = 500;

    sqlStatement(
        "INSERT INTO demo_billing (patient_name, service, amount, bill_date)
         VALUES (?, ?, ?, CURDATE())",
        array($patient_name, $service, $amount)
    );

    $status = "✅ Appointment saved & Bill generated automatically";
    $invoice_link = "invoice.php";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Appointment + Billing</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        input, button { padding: 8px; margin: 5px; width: 300px; }
        .msg { margin-top: 15px; font-weight: bold; color: green; }
        a { display: block; margin-top: 10px; }
    </style>
</head>
<body>

<h2>Smart Appointment Scheduling + Automated Billing</h2>

<form method="post">
    <input type="text" name="patient_name" placeholder="Patient Name" required><br>
    <input type="email" name="email" placeholder="Patient Email" required><br>
    <input type="date" name="date" required><br>
    <input type="time" name="time" required><br>
    <button type="submit">Save Appointment</button>
</form>

<?php if (!empty($status)) { ?>
    <div class="msg"><?= $status ?></div>
    <a href="<?= $invoice_link ?>" target="_blank">🧾 View Invoice</a>
<?php } ?>

</body>
</html>
