<?php
$file = __DIR__ . '/registrations.txt';
$rows = [];


if (file_exists($file)) {
$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
$parts = explode('|', $line);
if (count($parts) >= 5) {
$rows[] = $parts;
}
}
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Registered Students</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;background:#f7fafc;color:#333}
.container{max-width:900px;margin:2rem auto;background:#fff;padding:1rem;border-radius:8px}
table{