<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// OpenEMR globals
require_once(__DIR__ . "/../globals.php");

$suggestions = [];
$warning = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $symptoms = strtolower(trim($_POST['symptoms']));

    if (str_contains($symptoms, 'fever')) {
        $suggestions[] = "Maintain hydration and monitor body temperature regularly.";
    }

    if (str_contains($symptoms, 'cough')) {
        $suggestions[] = "Avoid cold exposure and prefer warm fluids.";
    }

    if (str_contains($symptoms, 'headache')) {
        $suggestions[] = "Ensure adequate rest and reduce screen exposure.";
    }

    if (str_contains($symptoms, 'vomiting') || str_contains($symptoms, 'nausea')) {
        $suggestions[] = "Eat light food and avoid dehydration.";
    }

    if (empty($suggestions)) {
        $warning = "No general suggestions found. Please consult a doctor.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>AI Assisted Symptom Suggestions</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        textarea, button { width: 400px; padding: 10px; margin-top: 10px; }
        .box { margin-top: 20px; padding: 15px; border: 1px solid #ccc; }
        .disclaimer { color: red; font-size: 14px; margin-top: 20px; }
    </style>
</head>
<body>

<h2>AI Assisted Symptom Suggestion (Supportive)</h2>

<form method="post">
    <textarea name="symptoms" rows="4" placeholder="Enter symptoms (e.g. fever, cough, headache)" required></textarea><br>
    <button type="submit">Get Suggestions</button>
</form>

<?php if (!empty($suggestions)) { ?>
    <div class="box">
        <b>AI Assisted Suggestions:</b>
        <ul>
            <?php foreach ($suggestions as $s) echo "<li>$s</li>"; ?>
        </ul>
    </div>
<?php } ?>

<?php if (!empty($warning)) echo "<div class='box'>$warning</div>"; ?>

<div class="disclaimer">
 This feature provides general health suggestions only. It is NOT a medical diagnosis.
</div>

</body>
</html>
