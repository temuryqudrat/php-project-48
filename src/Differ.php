<?php

namespace Differ\Differ;

use RuntimeException;

use function Differ\Diff\buildDiff;
use function Differ\Formatters\formatDiff;
use function Differ\Parsers\parse;

function genDiff(string $pathToFile1, string $pathToFile2, string $format = 'stylish'): string
{
    $first = readData($pathToFile1);
    $second = readData($pathToFile2);

    return formatDiff(buildDiff($first, $second), $format);
}

function readData(string $path): mixed
{
    $content = @file_get_contents($path);
    if ($content === false) {
        throw new RuntimeException("Unable to read file: {$path}");
    }

    $format = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    try {
        return parse($content, $format);
    } catch (RuntimeException $error) {
        throw new RuntimeException("{$path}: " . $error->getMessage(), 0, $error);
    }
}
