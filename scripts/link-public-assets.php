<?php

$root = dirname(__DIR__);

$links = [
    'dash' => ['target' => $root . DIRECTORY_SEPARATOR . 'dash', 'relative' => '../dash'],
    'themes' => ['target' => $root . DIRECTORY_SEPARATOR . 'themes', 'relative' => '../themes'],
    'storage' => ['target' => $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'public', 'relative' => '../storage/app/public'],
];

foreach ($links as $directory => $asset) {
    $target = $asset['target'];
    $link = $root . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . $directory;

    if (!is_dir($target)) {
        fwrite(STDERR, "The asset directory {$target} does not exist.\n");
        exit(1);
    }

    if (is_link($link)) {
        if (realpath($link) !== realpath($target)) {
            fwrite(STDERR, "The existing public/{$directory} symlink points to the wrong location.\n");
            exit(1);
        }

        continue;
    }

    if (is_dir($link)) {
        continue;
    }

    if (file_exists($link)) {
        fwrite(STDERR, "public/{$directory} exists but is not a directory or symlink.\n");
        exit(1);
    }

    if (PHP_OS_FAMILY === 'Windows') {
        fwrite(STDOUT, "Skipping public/{$directory} symlink on Windows.\n");
        continue;
    }

    if (!symlink($asset['relative'], $link)) {
        fwrite(STDERR, "Could not create public/{$directory} symlink.\n");
        exit(1);
    }
}

fwrite(STDOUT, "Public asset paths are ready.\n");
