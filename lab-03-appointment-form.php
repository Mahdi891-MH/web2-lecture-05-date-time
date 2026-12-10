<?php
require_once __DIR__ . "/functions.php";
$date = field($_POST, "date");
$time = field($_POST, "time");
$error = "";
$appointment = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $appointment = parseDate($date . " " . $time, "Y-m-d H:i");
    if ($appointment === null) {
        $error = "Enter a valid date and time.";
    } elseif ($appointment < new DateTimeImmutable("now")) {
        $error = "Appointment cannot be in the past.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 03 - Appointment Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><main class="container">
    <p class="course">Web Development II / Lecture 05</p>
    <a class="back" href="index.php">&larr; All practical labs</a>
    <h1>Lab 03 - Appointment Form</h1>
    <p class="intro">Validate an appointment using the Kabul time zone.</p>
    <section class="card">
<?php if ($error !== ""): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
<?php if ($appointment !== null && $error === ""): ?>
<p class="result">Appointment confirmed for <?= e($appointment->format("l, F j, Y - h:i A (T)")) ?>.</p>
<?php endif; ?>
<form method="post">
    <label for="date">Appointment date</label>
    <input type="date" id="date" name="date" value="<?= e($date) ?>" required>
    <label for="time">Appointment time</label>
    <input type="time" id="time" name="time" value="<?= e($time) ?>" required>
    <button type="submit">Check appointment</button>
</form>
<p class="note">All appointments are interpreted in Asia/Kabul. This exercise validates dates without saving bookings.</p>
    </section>
</main></body></html>
