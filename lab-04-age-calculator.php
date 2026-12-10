<?php
require_once __DIR__ . "/functions.php";
$today = new DateTimeImmutable("today");
$birthValue = field($_POST, "birth_date");
$age = null;
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $birthDate = parseDate($birthValue);
    if ($birthDate === null) {
        $error = "Enter a valid date of birth.";
    } elseif ($birthDate > $today) {
        $error = "Date of birth cannot be in the future.";
    } else {
        $age = $birthDate->diff($today);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 04 - Age Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><main class="container">
    <p class="course">Web Development II / Lecture 05</p>
    <a class="back" href="index.php">&larr; All practical labs</a>
    <h1>Lab 04 - Age Calculator</h1>
    <p class="intro">Calculate calendar age using DateTime diff().</p>
    <section class="card">
<?php if ($error !== ""): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <label for="birth_date">Date of birth</label>
    <input type="date" id="birth_date" name="birth_date" value="<?= e($birthValue) ?>" max="<?= e($today->format("Y-m-d")) ?>" required>
    <button type="submit">Calculate age</button>
</form>
<?php if ($age !== null): ?>
<p class="result">Age: <strong><?= $age->y ?> years, <?= $age->m ?> months and <?= $age->d ?> days</strong>.</p>
<?php endif; ?>
    </section>
</main></body></html>
