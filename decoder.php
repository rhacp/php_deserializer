<?php

$inputFile = __DIR__ . '/input.txt';
$outputFile = __DIR__ . '/output.json';

if (!file_exists($inputFile)) {
    fwrite(STDERR, "Input file not found: {$inputFile}" . PHP_EOL);
    exit(1);
}

$raw = file_get_contents($inputFile);

if ($raw === false) {
    fwrite(STDERR, "Failed to read input file." . PHP_EOL);
    exit(1);
}

// Remove UTF-8 BOM if present
$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);

// Important: do NOT trim aggressively, because serialized strings contain exact lengths.
// Only remove trailing line breaks that may come from the text editor.
$raw = rtrim($raw, "\r\n");

$data = @unserialize($raw, ['allowed_classes' => false]);

if ($data === false && $raw !== 'b:0;') {
    fwrite(STDERR, "Failed to unserialize input. The string may be incomplete or invalid." . PHP_EOL);
    exit(1);
}

$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

if ($json === false) {
    fwrite(STDERR, "Failed to encode JSON: " . json_last_error_msg() . PHP_EOL);
    exit(1);
}

file_put_contents($outputFile, $json);

echo $json . PHP_EOL;
echo PHP_EOL . "Saved JSON to: {$outputFile}" . PHP_EOL;