<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// OpenEMR globals
require_once(__DIR__ . "/../globals.php");
$srcdir = $GLOBALS['srcdir'];
require_once("$srcdir/sql.inc.php");



$prescriptions = [
    'Paracetamol',
    'Aspirin',
    'Warfarin'
];

//  Basic drug interaction rules
$danger_pairs = [
    ['aspirin', 'warfarin'],
    ['paracetamol', 'alcohol']
];

$alerts = [];

// Interaction check
for ($i = 0; $i < count($prescriptions); $i++) {
    for ($j = $i + 1; $j < count($prescriptions); $j++) {

        $d1 = strtolower($prescriptions[$i]);
        $d2 = strtolower($prescriptions[$j]);

        foreach ($danger_pairs as $pair) {
            if (
                ($d1 === $pair[0] && $d2 === $pair[1]) ||
                ($d1 === $pair[1] && $d2 === $pair[0])
            ) {
                $alerts[] = "Interaction Alert: {$prescriptions[$i]} + {$prescriptions[$j]} may cause adverse effects.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prescription History & Drug Interaction Alerts</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .alert { color: red; font-weight: bold; margin-bottom: 15px; }
        ul { margin-top: 10px; }
        .disclaimer { margin-top: 20px; font-size: 14px; color: #555; }
    </style>
</head>
<body>

<h2>Prescription History</h2>

<ul>
<?php foreach ($prescriptions as $p) echo "<li>$p</li>"; ?>
</ul>

<?php if (!empty($alerts)) { ?>
    <div class="alert">
        <?php foreach ($alerts as $a) echo $a . "<br>"; ?>
    </div>
<?php } ?>

<div class="disclaimer">
Drug interaction alerts are supportive only and must be clinically verified.
</div>

</body>
</html>
