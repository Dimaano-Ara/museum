<?php
echo "projectRoot: " . realpath(__DIR__ . '/../app/views/ar/../../../') . PHP_EOL;
$d = realpath(__DIR__ . '/../assets/models');
echo "assets/models: " . ($d ? $d : 'NULL') . PHP_EOL;
if ($d && is_dir($d)) {
    foreach (scandir($d) as $f) {
        echo "- $f" . PHP_EOL;
    }
}
