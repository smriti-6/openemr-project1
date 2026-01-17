<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once("../../globals.php");
require_once("$srcdir/sql.inc");

$pid = $_GET['pid'] ?? 0;

$patient = sqlQuery(
    "SELECT fname, lname, sex, DOB 
     FROM patient_data WHERE pid = ?",
    [$pid]
);

$vitals = sqlQuery(
    "SELECT systolic, diastolic, bmi, date 
     FROM form_vitals 
     WHERE pid = ?
     ORDER BY date DESC LIMIT 1",
    [$pid]
);

$status = "Normal";
$color = "success";

if ($vitals['systolic'] > 140) {
    $status = "High Blood Pressure";
    $color = "danger";
} elseif ($vitals['bmi'] > 25) {
    $status = "Overweight";
    $color = "warning";
}

<!DOCTYPE html>
<html>
<head>
    <title>Patient Health Report</title>
    <link rel="stylesheet" href="../../themes/style.css">
</head>
<body>

<h2>Patient Health Report (PID: <?php echo htmlspecialchars($pid); ?>)</h2>

<table border="1" cellpadding="6">
<tr>
    <th>Date</th>
    <th>BP</th>
    <th>Pulse</th>
    <th>Temperature</th>
    <th>BMI</th>
</tr>

<?php
$res = sqlStatement(
    "SELECT date, bps, bpd, pulse, temperature, BMI
     FROM form_vitals
     WHERE pid = ?
     ORDER BY date DESC",
    [$pid]
);

while ($row = sqlFetchArray($res)) {
    echo "<tr>";
    echo "<td>{$row['date']}</td>";
    echo "<td>{$row['bps']}/{$row['bpd']}</td>";
    echo "<td>{$row['pulse']}</td>";
    echo "<td>{$row['temperature']}</td>";
    echo "<td>{$row['BMI']}</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>
