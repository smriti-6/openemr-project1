<?php
/* Load OpenEMR environment */
require_once(__DIR__ . "/../globals.php");
require_once($GLOBALS['srcdir'] . "/sql.inc.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id = $_POST['student_id'] ?? '';
    $category   = $_POST['category'] ?? '';
    $pid        = 0; // demo purpose

    if (!empty($student_id) && !empty($category)) {

        sqlStatement(
            "INSERT INTO student_visit_log (pid, student_id, category)
             VALUES (?, ?, ?)",
            [$pid, $student_id, $category]
        );

        $msg = "✅ Visit logged successfully";
    } else {
        $msg = "❌ Student ID or Category missing";
    }
}
?>


<html>
<head>
    <title>Add Student Visit</title>
</head>
<body>

<h2>Add Student Visit</h2>

<?php if (!empty($msg)) echo "<p style='color:green;'>$msg</p>"; ?>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br><br>

    Category:
    <select name="category">
        <option value="Student">Student</option>
        <option value="Staff">Staff</option>
    </select><br><br>

    <input type="submit" value="Add Visit">
</form>

</body>
</html>
