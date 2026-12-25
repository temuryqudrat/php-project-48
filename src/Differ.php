<?php

namespace Differ\Differ;

use RuntimeException;
use stdClass;

use function Differ\Formatters\formatDiff;
use function Differ\Parsers\parse;
use function Functional\sort as sortCollection;

function genDiff(string $pathToFile1, string $pathToFile2, string $format = 'stylish'): string
{
    $first = parseFile($pathToFile1);
    $second = parseFile($pathToFile2);

    return formatDiff(buildDiff($first, $second), $format);
}

function parseFile(string $path): mixed
{
    $content = readData($path);
    $fileFormat = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    try {
        return parse($content, $fileFormat);
    } catch (RuntimeException $error) {
        throw new RuntimeException($path . ': ' . $error->getMessage(), 0, $error);
    }
}

function readData(string $path): string
{
    set_error_handler(static function (int $severity, string $message) use ($path): never {
        throw new RuntimeException("Unable to read file: {$path} ({$message})");
    }, E_WARNING);

    try {
        $content = file_get_contents($path);
    } finally {
        restore_error_handler();
    }

    if ($content === false) {
        throw new RuntimeException("Unable to read file: {$path}");
    }

    return $content;
}

function buildDiff(mixed $first, mixed $second): array
{
    if (!$first instanceof stdClass || !$second instanceof stdClass) {
        throw new RuntimeException('Both files must contain mappings');
    }

    $firstValues = get_object_vars($first);
    $secondValues = get_object_vars($second);
    $keys = array_keys($firstValues + $secondValues);
    $orderedKeys = sortCollection($keys, static fn (int|string $left, int|string $right): int => strcmp(
        (string) $left,
        (string) $right
    ));

    return array_map(static function (int|string $key) use ($firstValues, $secondValues): array {
        if (!array_key_exists($key, $firstValues)) {
            return [
                'key' => $key,
                'type' => 'added',
                'value' => $secondValues[$key],
            ];
        }

        if (!array_key_exists($key, $secondValues)) {
            return [
                'key' => $key,
                'type' => 'removed',
                'value' => $firstValues[$key],
            ];
        }

        $oldValue = $firstValues[$key];
        $newValue = $secondValues[$key];

        if ($oldValue instanceof stdClass && $newValue instanceof stdClass) {
            return [
                'key' => $key,
                'type' => 'nested',
                'children' => buildDiff($oldValue, $newValue),
            ];
        }

        if ($oldValue === $newValue) {
            return [
                'key' => $key,
                'type' => 'unchanged',
                'value' => $oldValue,
            ];
        }

        return [
            'key' => $key,
            'type' => 'changed',
            'oldValue' => $oldValue,
            'newValue' => $newValue,
        ];
    }, $orderedKeys);
}
