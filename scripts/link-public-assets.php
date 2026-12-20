<?php

$root = dirname(__DIR__);

foreach (['dash', 'themes'] as $directory) {
    $target = $root . DIRECTORY_SEPARATOR . $directory;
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

    if (!symlink('../' . $directory, $link)) {
        fwrite(STDERR, "Could not create public/{$directory} symlink.\n");
        exit(1);
    }
}

fwrite(STDOUT, "Public asset paths are ready.\n");
