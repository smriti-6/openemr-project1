<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Correct includes
require_once(__DIR__ . "/../globals.php");
require_once($GLOBALS['srcdir'] . "/sql.inc.php");

use OpenEMR\Core\Header;

$pid = isset($_GET['pid']) ? intval($_GET['pid']) : 0;
if ($pid === 0) {
    die("<h3 style='color:red'>Invalid Patient ID</h3>");
}

// Form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $reason     = $_POST['reason'] ?? '';
    $symptoms   = $_POST['symptoms'] ?? '';
    $notes      = $_POST['notes'] ?? '';

    // ✅ Insert into database
    sqlStatement(
        "INSERT INTO student_visits (pid, student_id, reason, symptoms, notes, visit_date)
         VALUES (?, ?, ?, ?, ?, NOW())",
        [$pid, $student_id, $reason, $symptoms, $notes]
    );

    echo "<div style='color:green;font-weight:bold'>Student Visit Saved</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Visit Form</title>
    <?php Header::setupHeader(); ?>
</head>
<body>

<h2>Student Visit Form</h2>

<form method="POST">
    <label>Student ID</label><br>
    <input type="text" name="student_id" placeholder="Enter Student ID" required><br><br>

    <label>Reason for Visit</label><br>
    <input type="text" name="reason" required><br><br>

    <label>Symptoms</label><br>
    <textarea name="symptoms"></textarea><br><br>

    <label>Doctor Notes</label><br>
    <textarea name="notes"></textarea><br><br>

    <button type="submit">Save Visit</button>
</form>

<br>
<a href="students_visit_report.php?pid=<?php echo $pid; ?>">View Student Visit Report</a>

</body>
</html>
