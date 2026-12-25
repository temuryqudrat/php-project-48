<?php

namespace Differ\Differ;

use RuntimeException;
use stdClass;

use function Differ\Formatters\formatDiff;
use function Differ\Parsers\parse;

function genDiff(string $pathToFile1, string $pathToFile2, string $format = 'stylish'): string
{
    [$first, $second] = array_map(static function (string $path): mixed {
        $content = readData($path);
        $format = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        try {
            return parse($content, $format);
        } catch (RuntimeException $error) {
            $message = $error->getMessage();
            throw new RuntimeException("{$path}: {$message}", 0, $error);
        }
    }, [$pathToFile1, $pathToFile2]);

    return formatDiff(buildDiff($first, $second), $format);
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
    $orderedValues = $firstValues + $secondValues;
    ksort($orderedValues, SORT_STRING);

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
    }, array_keys($orderedValues));
}
