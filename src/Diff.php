<?php

namespace Differ\Diff;

use RuntimeException;
use stdClass;

function buildDiff(mixed $first, mixed $second): array
{
    if (!$first instanceof stdClass || !$second instanceof stdClass) {
        throw new RuntimeException('Both files must contain mappings');
    }

    $firstValues = get_object_vars($first);
    $secondValues = get_object_vars($second);
    $keys = array_keys($firstValues + $secondValues);
    sort($keys, SORT_STRING);

    return array_map(static function (int|string $key) use ($firstValues, $secondValues): array {
        if (!array_key_exists($key, $firstValues)) {
            return ['key' => $key, 'type' => 'added', 'value' => $secondValues[$key]];
        }

        if (!array_key_exists($key, $secondValues)) {
            return ['key' => $key, 'type' => 'removed', 'value' => $firstValues[$key]];
        }

        $oldValue = $firstValues[$key];
        $newValue = $secondValues[$key];

        if ($oldValue instanceof stdClass && $newValue instanceof stdClass) {
            return ['key' => $key, 'type' => 'nested', 'children' => buildDiff($oldValue, $newValue)];
        }

        if ($oldValue === $newValue) {
            return ['key' => $key, 'type' => 'unchanged', 'value' => $oldValue];
        }

        return ['key' => $key, 'type' => 'changed', 'oldValue' => $oldValue, 'newValue' => $newValue];
    }, $keys);
}
