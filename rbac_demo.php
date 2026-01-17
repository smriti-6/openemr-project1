<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// OpenEMR globals
require_once(__DIR__ . "/../globals.php");

//  Get logged-in user role (OpenEMR session)
$role = $_SESSION['userrole'] ?? 'receptionist'; // demo default

// Define role permissions
$permissions = [
    'doctor' => ['view_prescriptions', 'write_prescriptions', 'view_billing'],
    'nurse'  => ['view_prescriptions'],
    'receptionist' => ['create_appointment', 'view_billing']
];

function canAccess($perm, $role, $permissions) {
    return in_array($perm, $permissions[$role] ?? []);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Role Based Access Control Demo</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        .box { border: 1px solid #ccc; padding: 15px; margin-bottom: 10px; }
        .deny { color: red; }
        .allow { color: green; }
    </style>
</head>
<body>

<h2>Role Based Access Control</h2>

<p><b>Logged-in Role:</b> <?= ucfirst($role) ?></p>

<div class="box">
    <b>Prescription Module</b><br>
    <?php if (canAccess('view_prescriptions', $role, $permissions)) { ?>
        <span class="allow">✔ Access Granted</span>
    <?php } else { ?>
        <span class="deny">✖ Access Denied</span>
    <?php } ?>
</div>

<div class="box">
    <b>Write Prescription</b><br>
    <?php if (canAccess('write_prescriptions', $role, $permissions)) { ?>
        <span class="allow">✔ Access Granted</span>
    <?php } else { ?>
        <span class="deny">✖ Access Denied</span>
    <?php } ?>
</div>

<div class="box">
    <b>Billing Module</b><br>
    <?php if (canAccess('view_billing', $role, $permissions)) { ?>
        <span class="allow">✔ Access Granted</span>
    <?php } else { ?>
        <span class="deny">✖ Access Denied</span>
    <?php } ?>
</div>

<div class="box">
    <b>Appointment Creation</b><br>
    <?php if (canAccess('create_appointment', $role, $permissions)) { ?>
        <span class="allow">✔ Access Granted</span>
    <?php } else { ?>
        <span class="deny">✖ Access Denied</span>
    <?php } ?>
</div>

</body>
</html>
