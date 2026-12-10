<?php
require_once __DIR__ . "/functions.php";
$today = new DateTimeImmutable("today");
$startValue = field($_GET, "start", $today->format("Y-m-d"));
$endValue = field($_GET, "end", $today->modify("+6 days")->format("Y-m-d"));
$start = parseDate($startValue);
$end = parseDate($endValue);
$period = null;
$error = "";
if ($start === null || $end === null) {
    $error = "Enter valid start and end dates.";
} elseif ($end < $start) {
    $error = "End date must not be earlier than start date.";
} elseif ($start->diff($end)->days > 365) {
    $error = "Choose a range of no more than 366 days.";
} else {
    $period = new DatePeriod($start, new DateInterval("P1D"), $end->modify("+1 day"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 07 - Date Range Generator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><main class="container">
    <p class="course">Web Development II / Lecture 05</p>
    <a class="back" href="index.php">&larr; All practical labs</a>
    <h1>Lab 07 - Date Range Generator</h1>
    <p class="intro">Generate daily dates with DatePeriod and DateInterval.</p>
    <section class="card">
<?php if ($error !== ""): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
<form method="get">
    <label for="start">Start date</label>
    <input type="date" id="start" name="start" value="<?= e($startValue) ?>" required>
    <label for="end">End date</label>
    <input type="date" id="end" name="end" value="<?= e($endValue) ?>" required>
    <button type="submit">Generate dates</button>
</form>
<?php if ($period !== null): ?>
    <h2 style="margin-top: 22px;">Date range</h2>
    <table><thead><tr><th>Date</th><th>Day</th><th>Type</th></tr></thead><tbody>
    <?php foreach ($period as $day): ?>
        <?php $weekend = (int) $day->format("N") >= 6; ?>
        <tr class="<?= $weekend ? "weekend" : "" ?>"><td><?= e($day->format("Y-m-d")) ?></td><td><?= e($day->format("l")) ?></td><td><?= $weekend ? "Weekend" : "Weekday" ?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
<?php endif; ?>
<p class="note">Both dates are included. Saturday and Sunday are highlighted in this example. The range is limited to 366 days.</p>
    </section>
</main></body></html>
