<?php

$inputFile = __DIR__ . '/debug/input.txt';
$outputFile = __DIR__ . '/debug/output.json';

if (!file_exists($inputFile)) {
    echo "Input file not found: {$inputFile}" . PHP_EOL;
    exit(1);
}

$raw = file_get_contents($inputFile);

if ($raw === false) {
    echo "Failed to read input file." . PHP_EOL;
    exit(1);
}

// Remove UTF-8 BOM if present
$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);

// Remove trailing new lines but DO NOT trim other whitespace
$raw = rtrim($raw, "\r\n");

// Try to unserialize
$data = @unserialize($raw, ['allowed_classes' => false]);

if ($data === false && $raw !== 'b:0;') {
    echo "Failed to unserialize input. The serialized string may be incomplete." . PHP_EOL;
    exit(1);
}

// Convert to JSON
$json = json_encode(
    $data,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

if ($json === false) {
    echo "JSON encoding failed: " . json_last_error_msg() . PHP_EOL;
    exit(1);
}

// Save JSON file
file_put_contents($outputFile, $json);

// Print to console
echo $json . PHP_EOL;
echo PHP_EOL . "Saved JSON to: {$outputFile}" . PHP_EOL;