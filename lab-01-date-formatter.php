<?php
require_once __DIR__ . "/functions.php";
$timestamp = time();
$formats = ["Y-m-d", "d/m/Y", "m-d-Y", "F j, Y", "l, F j, Y", "H:i:s", "h:i A", "l", "F"];
$characters = [
    "Y" => "Four-digit year", "m" => "Month with leading zero", "d" => "Day with leading zero",
    "F" => "Full month name", "j" => "Day without leading zero", "l" => "Full weekday name",
    "H" => "24-hour hour with leading zero", "h" => "12-hour hour with leading zero",
    "i" => "Minutes", "s" => "Seconds", "A" => "AM or PM"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 01 - Date Formatter</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><main class="container">
    <p class="course">Web Development II / Lecture 05</p>
    <a class="back" href="index.php">&larr; All practical labs</a>
    <h1>Lab 01 - Date Formatter</h1>
    <p class="intro">Displaying one timestamp using PHP date().</p>
    <section class="card">
<h2>Current date and time</h2>
<p>Time zone: <strong><?= e(date_default_timezone_get()) ?></strong></p>
<table><thead><tr><th>Format</th><th>Output</th></tr></thead><tbody>
<?php foreach ($formats as $format): ?>
<tr><td><code><?= e($format) ?></code></td><td><?= e(date($format, $timestamp)) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<h2 style="margin-top: 22px;">Format characters</h2>
<table><thead><tr><th>Character</th><th>Meaning</th></tr></thead><tbody>
<?php foreach ($characters as $character => $meaning): ?>
<tr><td><code><?= e($character) ?></code></td><td><?= e($meaning) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
    </section>
</main></body></html>
