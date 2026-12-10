<?php
require_once __DIR__ . "/functions.php";
$now = new DateTime("now");
$defaultDate = (clone $now)->modify("+14 days")->format("Y-m-d");
$eventValue = field($_GET, "event_date", $defaultDate);
$event = parseDate($eventValue);
if ($event !== null) {
    $difference = $now->diff($event);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 02 - Event Countdown</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><main class="container">
    <p class="course">Web Development II / Lecture 05</p>
    <a class="back" href="index.php">&larr; All practical labs</a>
    <h1>Lab 02 - Event Countdown</h1>
    <p class="intro">Calculate the difference between the current time and an event.</p>
    <section class="card">
<form method="get">
    <label for="event_date">Event date</label>
    <input type="date" id="event_date" name="event_date" value="<?= e($eventValue) ?>" required>
    <button type="submit">Calculate countdown</button>
</form>
<p>Current time: <?= e($now->format("Y-m-d H:i:s")) ?></p>
<?php if ($event === null): ?>
    <p class="errors">Enter a valid event date.</p>
<?php elseif ($event < $now): ?>
    <p class="result">Event passed</p>
<?php else: ?>
    <p class="result">Remaining: <?= $difference->days ?> days, <?= $difference->h ?> hours and <?= $difference->i ?> minutes.</p>
<?php endif; ?>
<p class="note">The event begins at midnight in Asia/Kabul. Remaining days are complete days.</p>
    </section>
</main></body></html>
