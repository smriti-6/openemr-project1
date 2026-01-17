<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once dirname(__FILE__, 2) . "/globals.php";
require_once $GLOBALS['srcdir'] . "/api.inc";

use OpenEMR\Core\Header;

// simple auth check
if (!$_SESSION['authUser']) {
    die("Unauthorized");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tele Consultation Requests</title>
    <?php Header::setupHeader(); ?>
</head>
<body class="container mt-4">

<h3>📞 Tele Consultation Requests</h3>

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Patient Name</th>
            <th>Email</th>
            <th>Reason</th>
            <th>Request Date</th>
        </tr>
    </thead>
    <tbody>

<?php
$res = sqlStatement(
    "SELECT id, patient_name , email, reason, request_date 
     FROM tele_consult_requests 
     ORDER BY request_date DESC"
);

while ($row = sqlFetchArray($res)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
    echo "<td>" . htmlspecialchars($row['patient_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
    echo "<td>" . htmlspecialchars($row['reason']) . "</td>";
    echo "<td>" . htmlspecialchars($row['request_date']) . "</td>";

    echo "</tr>";
}
?>

    </tbody>
</table>

</body>
</html>
