<?php

namespace Differ\Formatters;

use RuntimeException;

function formatDiff(array $diff, string $format): string
{
    return match ($format) {
        'stylish' => stylish($diff),
        default => throw new RuntimeException("Unsupported report format: {$format}"),
    };
}

function stylish(array $diff): string
{
    $lines = array_map(static function (array $node): string {
        $key = $node['key'];

        return match ($node['type']) {
            'added' => "  + {$key}: " . formatValue($node['value']),
            'removed' => "  - {$key}: " . formatValue($node['value']),
            'unchanged' => "    {$key}: " . formatValue($node['value']),
            'changed' => "  - {$key}: " . formatValue($node['oldValue'])
                . "\n  + {$key}: " . formatValue($node['newValue']),
        };
    }, $diff);

    return implode("\n", ['{', ...$lines, '}']);
}

function formatValue(mixed $value): string
{
    return is_string($value) ? $value : json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
}
