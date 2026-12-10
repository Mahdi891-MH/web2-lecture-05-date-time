<?php
require_once __DIR__ . "/functions.php";
$utc = new DateTime("now", new DateTimeZone("UTC"));
$zones = ["UTC", "Asia/Kabul", "Europe/London", "America/New_York"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 06 - Time Zone Converter</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><main class="container">
    <p class="course">Web Development II / Lecture 05</p>
    <a class="back" href="index.php">&larr; All practical labs</a>
    <h1>Lab 06 - Time Zone Converter</h1>
    <p class="intro">Convert a single UTC DateTime to named time zones.</p>
    <section class="card">
<table><thead><tr><th>Time zone</th><th>Local date and time</th><th>UTC offset</th></tr></thead><tbody>
<?php foreach ($zones as $zone): ?>
    <?php $local = clone $utc; $local->setTimezone(new DateTimeZone($zone)); ?>
    <tr><td><?= e($zone) ?></td><td><?= e($local->format("Y-m-d H:i:s")) ?></td><td><?= e($local->format("P")) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<p class="note">All rows represent the same instant. Named time zones account for daylight saving and historical rule changes; manually adding fixed offsets can produce incorrect local times.</p>
    </section>
</main></body></html>
