<?php
require_once(__DIR__ . "/../globals.php");
require_once($GLOBALS['srcdir'] . "/sql.inc.php");

use OpenEMR\Common\Csrf\CsrfUtils;

$pid = $_GET['pid'] ?? 1; // demo patient
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Health Analytics Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="body_top">

<h2>Patient Health Analytics Dashboard</h2>

<?php
$res = sqlStatement(
    "SELECT date, bps, bpd, BMI 
     FROM form_vitals 
     WHERE pid = ? 
     ORDER BY date ASC",
    [$pid]
);

$dates = [];
$bps = [];
$bpd = [];
$bmi = [];

while ($row = sqlFetchArray($res)) {
    $dates[] = date("d-M", strtotime($row['date']));
    $bps[] = (int)$row['bps'];
    $bpd[] = (int)$row['bpd'];
    $bmi[] = (float)$row['BMI'];
}
?>

<canvas id="bpChart" width="800" height="400"></canvas>
<canvas id="bmiChart" width="800" height="400"></canvas>

<script>
const labels = <?php echo json_encode($dates); ?>;

new Chart(document.getElementById('bpChart'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Systolic BP',
                data: <?php echo json_encode($bps); ?>,
                borderColor: 'red',
                fill: false
            },
            {
                label: 'Diastolic BP',
                data: <?php echo json_encode($bpd); ?>,
                borderColor: 'blue',
                fill: false
            }
        ]
    }
});

new Chart(document.getElementById('bmiChart'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'BMI',
                data: <?php echo json_encode($bmi); ?>,
                borderColor: 'green',
                fill: false
            }
        ]
    }
});
</script>

</body>
</html>
