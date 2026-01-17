<?php
/**
 * Tele Consultation Request (Basic Demo)
 * OpenEMR Custom Module
 */

require_once(dirname(__FILE__, 2) . "/globals.php");

use OpenEMR\Core\Header;

Header::setupHeader();

// ---- HANDLE FORM SUBMIT ----
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patient_name  = trim($_POST['patient_name'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $reason        = trim($_POST['reason'] ?? '');

    if ($patient_name && $email && $reason) {

        // ---- INSERT INTO DATABASE ----
        sqlStatement(
            "INSERT INTO tele_consult_requests 
             (patient_name, email, reason, request_date)
             VALUES (?, ?, ?, NOW())",
            [$patient_name, $email, $reason]
        );

        // ---- EMAIL DEMO ----
        $to = $email;
        $subject = "Tele Consultation Request Received";
        $body = "Hello $patient_name,\n\n"
              . "Your tele-consultation request has been received.\n"
              . "Reason: $reason\n\n"
              . "Doctor will contact you shortly.\n\n"
              . "— OpenEMR";
        $headers = "From: openemr@localhost";

        @mail($to, $subject, $body, $headers);

        $msg = "✅ Request submitted & email triggered (demo)";
    } else {
        $msg = "❌ All fields are required";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tele Consultation Request</title>
</head>
<body>

<h2>📞 Tele Consultation Request</h2>

<?php if ($msg): ?>
    <p><strong><?php echo htmlspecialchars($msg); ?></strong></p>
<?php endif; ?>

<form method="post">
    <label>Patient Name:</label><br>
    <input type="text" name="patient_name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Reason for Consultation:</label><br>
    <textarea name="reason" required></textarea><br><br>

    <button type="submit">Submit Request</button>
</form>

</body>
</html>

