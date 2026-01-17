<?php
require_once(__DIR__ . "/../globals.php");
$srcdir = $GLOBALS['srcdir'];
require_once("$srcdir/sql.inc.php");

$res = sqlStatement("SELECT * FROM demo_billing ORDER BY id DESC LIMIT 1");
$row = sqlFetchArray($res);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .box { border: 1px solid #000; padding: 20px; width: 400px; }
    </style>
</head>
<body>

<h2>Invoice</h2>

<div class="box">
    <p><b>Patient Name:</b> <?= $row['patient_name'] ?></p>
    <p><b>Service:</b> <?= $row['service'] ?></p>
    <p><b>Amount:</b> ₹<?= $row['amount'] ?></p>
    <p><b>Date:</b> <?= $row['bill_date'] ?></p>

    <hr>
    <h3>Total: ₹<?= $row['amount'] ?></h3>
</div>

</body>
</html>
