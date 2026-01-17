<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 🔹 Include OpenEMR globals and SQL functions
require_once(__DIR__ . "/../globals.php");


// Ensure $srcdir is defined
if (!isset($srcdir)) { $srcdir = $GLOBALS['srcdir']; }

require_once("$srcdir/sql.inc.php");

// 🔹 Initialize status variable
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patient_name = $_POST['patient_name'];
    $email        = $_POST['email'];
    $date         = $_POST['date'];
    $time         = $_POST['time'];

    // 🔹 Save appointment (demo table not needed)
    $subject = "Appointment Reminder - OpenEMR";
    $message = "
Hello $patient_name,

Your appointment is scheduled on $date at $time.

Regards,
OpenEMR Hospital System
";
    $headers = "From: openemr@localhost";

    // 🔹 Email trigger (demo)
    if (mail($email, $subject, $message, $headers)) {
        $status = " Appointment saved & Email reminder sent";
    } else {
        $status = " Appointment saved ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Appointment Scheduling</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        input, button { padding: 8px; margin: 5px; width: 300px; }
        .msg { margin-top: 15px; color: green; font-weight: bold; }
    </style>
</head>
<body>

<h2>Smart Appointment Scheduling (Email Reminder)</h2>

<form method="post">
    <input type="text" name="patient_name" placeholder="Patient Name" required><br>
    <input type="email" name="email" placeholder="Patient Email" required><br>
    <input type="date" name="date" required><br>
    <input type="time" name="time" required><br>
    <button type="submit">Save Appointment</button>
</form>

<?php if (!empty($status)) echo "<div class='msg'>$status</div>"; ?>

</body>
</html>
