<?php
date_default_timezone_set("Asia/Kabul");

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

function field($source, $name, $default = "") {
    if (!array_key_exists($name, $source)) return $default;
    return is_string($source[$name]) ? trim($source[$name]) : "";
}

// Check the exact format to reject dates such as February 30.
function parseDate($value, $format = "Y-m-d") {
    try {
        $date = DateTimeImmutable::createFromFormat("!" . $format, $value, new DateTimeZone("Asia/Kabul"));
    } catch (ValueError $error) {
        return null;
    }
    if ($date === false || $date->format($format) !== $value || (int) $date->format("Y") < 1) {
        return null;
    }
    return $date;
}

function storageDirectory() {
    $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "web2-lab05-" . substr(hash("sha256", __DIR__), 0, 16) . DIRECTORY_SEPARATOR . "data";
    if (!is_dir($path) && !mkdir($path, 0700, true) && !is_dir($path)) {
        throw new RuntimeException("Unable to create the log directory.");
    }
    return $path;
}
