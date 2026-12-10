<?php
require_once __DIR__ . "/functions.php";
function deadlineStatus($current, $deadline) {
    return $current < $deadline ? "Open" : "Closed";
}
$now = new DateTimeImmutable("now");
$defaultDeadline = $now->modify("+7 days")->setTime(23, 59)->format('Y-m-d\TH:i');
$deadlineValue = field($_GET, "deadline", $defaultDeadline);
$deadline = parseDate($deadlineValue, 'Y-m-d\TH:i');
if ($deadline !== null) {
    $remaining = $now->diff($deadline);
    $testTimes = ["Before" => $deadline->modify("-1 minute"), "At deadline" => $deadline, "After" => $deadline->modify("+1 minute")];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 05 - Assignment Deadline</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><main class="container">
    <p class="course">Web Development II / Lecture 05</p>
    <a class="back" href="index.php">&larr; All practical labs</a>
    <h1>Lab 05 - Assignment Deadline</h1>
    <p class="intro">Compare the current time with a submission deadline.</p>
    <section class="card">
<form method="get">
    <label for="deadline">Submission deadline</label>
    <input type="datetime-local" name="deadline" id="deadline" value="<?= e($deadlineValue) ?>" required>
    <button type="submit">Check deadline</button>
</form>
<p>Current time: <?= e($now->format("Y-m-d H:i:s")) ?></p>
<?php if ($deadline === null): ?>
    <p class="errors">Enter a valid deadline.</p>
<?php else: ?>
    <p>Deadline: <?= e($deadline->format("Y-m-d H:i")) ?> (Asia/Kabul)</p>
    <p class="result">Status: <strong><?= deadlineStatus($now, $deadline) ?></strong>
    <?php if ($now < $deadline): ?>
        &mdash; <?= $remaining->days ?> days and <?= $remaining->h ?> hours remaining (plus <?= $remaining->i ?> minutes).
    <?php endif; ?></p>
    <h2>Boundary tests</h2>
    <table><thead><tr><th>Comparison time</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($testTimes as $label => $testTime): ?>
    <tr><td><?= e($label) ?>: <?= e($testTime->format("Y-m-d H:i")) ?></td><td><?= deadlineStatus($testTime, $deadline) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table>
<?php endif; ?>
<p class="note">Submissions close at the deadline itself. The default example is seven days from today.</p>
    </section>
</main></body></html>
