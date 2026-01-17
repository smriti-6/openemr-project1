<?php
if (!isset($_SESSION)) {
    session_start();
}

$allowed_roles = ['admin', 'physician'];

$userRole = $_SESSION['authUser'] ?? 'guest';

if (!in_array($userRole, $allowed_roles)) {
    die("Access denied: insufficient privileges");
}
