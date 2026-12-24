<?php

namespace Differ\Differ;

use RuntimeException;
use stdClass;

use function Differ\Parsers\parse;

function genDiff(string $pathToFile1, string $pathToFile2): string
{
    $first = readData($pathToFile1);
    $second = readData($pathToFile2);
    if (!$first instanceof stdClass || !$second instanceof stdClass) {
        throw new RuntimeException('Both files must contain mappings');
    }

    $firstValues = get_object_vars($first);
    $secondValues = get_object_vars($second);
    $keys = array_keys($firstValues + $secondValues);
    asort($keys, SORT_STRING);

    $lines = array_map(static function ($key) use ($firstValues, $secondValues): string {
        $inFirst = array_key_exists($key, $firstValues);
        $inSecond = array_key_exists($key, $secondValues);

        if ($inFirst && $inSecond && $firstValues[$key] === $secondValues[$key]) {
            return "    {$key}: " . formatValue($firstValues[$key]);
        }

        $removed = $inFirst ? "  - {$key}: " . formatValue($firstValues[$key]) : '';
        $added = $inSecond ? "  + {$key}: " . formatValue($secondValues[$key]) : '';

        return implode("\n", array_filter([$removed, $added]));
    }, $keys);

    return implode("\n", ['{', ...$lines, '}']);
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

function formatValue(mixed $value): string
{
    return is_string($value) ? $value : json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
}
