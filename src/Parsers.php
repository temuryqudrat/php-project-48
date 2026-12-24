<?php

namespace Differ\Parsers;

use JsonException;
use RuntimeException;

function parseFile(string $path): mixed
{
    $content = @file_get_contents($path);
    if ($content === false) {
        throw new RuntimeException("Unable to read file: {$path}");
    }

    try {
        return json_decode($content, flags: JSON_THROW_ON_ERROR);
    } catch (JsonException $error) {
        throw new RuntimeException("Invalid JSON in {$path}: " . $error->getMessage(), 0, $error);
    }
}
