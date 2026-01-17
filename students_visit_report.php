<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Correct includes
require_once(__DIR__ . "/../globals.php");
require_once($GLOBALS['srcdir'] . "/sql.inc.php");

use OpenEMR\Core\Header;

// Get patient ID
$pid = isset($_GET['pid']) ? intval($_GET['pid']) : 0;
if ($pid === 0) {
    die("<h3 style='color:red'>Invalid Patient ID</h3>");
}

// Fetch student visits for this patient
$visits = sqlStatement(
    "SELECT * FROM student_visits WHERE pid=? ORDER BY visit_date DESC",
    [$pid]
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Visit Report</title>
    <?php Header::setupHeader(); ?>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2>Student Visit Report</h2>

<table>
    <tr>
        <th>Date</th>
        <th>Student ID</th>
        <th>Reason</th>
        <th>Symptoms</th>
        <th>Notes</th>
    </tr>

<?php
while ($row = sqlFetchArray($visits)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['visit_date']) . "</td>";
    echo "<td>" . htmlspecialchars($row['student_id']) . "</td>";
    echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
    echo "<td>" . htmlspecialchars($row['symptoms']) . "</td>";
    echo "<td>" . htmlspecialchars($row['notes']) . "</td>";
    echo "</tr>";
}
?>
</table>

<br>
<a href="student_visit_form.php?pid=<?php echo $pid; ?>">➕ Add New Student Visit</a>

</body>
</html>
