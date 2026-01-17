<?php
require_once("../../globals.php");
require_once("$srcdir/sql.inc");

sqlStatement(
    "INSERT INTO tele_consultations
     (pid, consult_date, consult_time, symptoms, mode)
     VALUES (?, ?, ?, ?, 'online')",
    [
        $_POST['pid'],
        $_POST['consult_date'],
        $_POST['consult_time'],
        $_POST['symptoms']
    ]
);

echo "<h3>Online Consultation Requested Successfully</h3>";
