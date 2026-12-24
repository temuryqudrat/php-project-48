<?php

namespace Differ\Differ;

use RuntimeException;
use stdClass;

use function Differ\Parsers\parseFile;

function genDiff(string $pathToFile1, string $pathToFile2): string
{
    $first = parseFile($pathToFile1);
    $second = parseFile($pathToFile2);
    if (!$first instanceof stdClass || !$second instanceof stdClass) {
        throw new RuntimeException('Both files must contain JSON objects');
    }

    $firstValues = get_object_vars($first);
    $secondValues = get_object_vars($second);
    $keys = array_keys($firstValues + $secondValues);
    asort($keys, SORT_STRING);

    $lines = array_map(static function ($key) use ($firstValues, $secondValues): string {
        $inFirst = array_key_exists($key, $firstValues);
        $inSecond = array_key_exists($key, $secondValues);

        if ($inFirst && $inSecond && $firstValues[$key] === $secondValues[$key]) {
            return "  {$key}: " . formatValue($firstValues[$key]);
        }

        $removed = $inFirst ? "  - {$key}: " . formatValue($firstValues[$key]) : '';
        $added = $inSecond ? "  + {$key}: " . formatValue($secondValues[$key]) : '';

        return implode("\n", array_filter([$removed, $added]));
    }, $keys);

    return implode("\n", ['{', ...$lines, '}']);
}

function formatValue(mixed $value): string
{
    return is_string($value) ? $value : json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
}
