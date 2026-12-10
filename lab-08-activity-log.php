<?php
require_once __DIR__ . "/functions.php";
$activity = field($_POST, "activity");
$entries = [];
$error = "";
$saved = field($_GET, "saved") === "1";
try {
    $file = storageDirectory() . DIRECTORY_SEPARATOR . "activity.log";
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if ($activity === "" || strlen($activity) > 200 || preg_match('/[\x00-\x1F\x7F]/', $activity)) {
            $error = "Enter an activity of 1 to 200 bytes without line breaks or control characters.";
        } else {
            $timestamp = (new DateTimeImmutable("now"))->format(DateTimeInterface::ATOM);
            $line = $timestamp . " | " . $activity . PHP_EOL;
            if (file_put_contents($file, $line, FILE_APPEND | LOCK_EX) === false) {
                throw new RuntimeException("Unable to save the activity.");
            }
            header("Location: lab-08-activity-log.php?saved=1", true, 303);
            exit;
        }
    }
    if (is_file($file)) {
        $handle = fopen($file, "r");
        if ($handle === false) throw new RuntimeException("Unable to read the activity log.");
        if (!flock($handle, LOCK_SH)) {
            fclose($handle);
            throw new RuntimeException("Unable to lock the activity log.");
        }
        while (($line = fgets($handle)) !== false) {
            $entries[] = rtrim($line, "\r\n");
        }
        flock($handle, LOCK_UN);
        fclose($handle);
    }
} catch (RuntimeException $exception) {
    $error = "The activity log is unavailable. Check the storage permissions.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 08 - Activity Log</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><main class="container">
    <p class="course">Web Development II / Lecture 05</p>
    <a class="back" href="index.php">&larr; All practical labs</a>
    <h1>Lab 08 - Activity Log</h1>
    <p class="intro">Record activities with ISO-style timestamps using PHP file handling.</p>
    <section class="card">
<?php if ($error !== ""): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
<?php if ($saved && $error === ""): ?><p class="result">Activity saved.</p><?php endif; ?>
<form method="post">
    <label for="activity">Activity</label>
    <input type="text" id="activity" name="activity" value="<?= e($activity) ?>" maxlength="200" required>
    <button type="submit">Save activity</button>
</form>
<h2 style="margin-top: 22px;">Activity history</h2>
<?php if (!$entries): ?>
    <p>No activities recorded yet.</p>
<?php else: ?>
    <ul><?php foreach ($entries as $entry): ?><li><?= e($entry) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
<p class="note">Entries use ISO 8601 timestamps in Asia/Kabul and are saved in a local log outside the web root.</p>
    </section>
</main></body></html>
