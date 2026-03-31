<?php

declare(strict_types=1);

$root = getcwd();
$file = $root . '/vendor/cron/cron/src/Job/ShellJob.php';
if (!is_file($file)) {
    exit(0);
}

$content = file_get_contents($file);
if ($content === false) {
    exit(1);
}

if (str_contains($content, '?array $env = null')) {
    exit(0);
}

$search = 'public function setCommand($command, $cwd = null, array $env = null, $input = null, $timeout = 60, array $options = [])';
$replace = 'public function setCommand($command, $cwd = null, ?array $env = null, $input = null, $timeout = 60, array $options = [])';
if (!str_contains($content, $search)) {
    exit(0);
}

file_put_contents($file, str_replace($search, $replace, $content));
