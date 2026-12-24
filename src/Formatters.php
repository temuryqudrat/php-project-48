<?php

namespace Differ\Formatters;

use RuntimeException;
use stdClass;

const INDENT_SIZE = 4;

function formatDiff(array $diff, string $format): string
{
    return match ($format) {
        'stylish' => stylish($diff),
        default => throw new RuntimeException("Unsupported report format: {$format}"),
    };
}

function stylish(array $diff, int $depth = 0): string
{
    $level = $depth + 1;
    $indent = str_repeat(' ', $level * INDENT_SIZE - 2);
    $lines = array_map(static function (array $node) use ($indent, $level): string {
        $key = $node['key'];

        return match ($node['type']) {
            'added' => "{$indent}+ {$key}: " . formatValue($node['value'], $level),
            'removed' => "{$indent}- {$key}: " . formatValue($node['value'], $level),
            'unchanged' => "{$indent}  {$key}: " . formatValue($node['value'], $level),
            'changed' => "{$indent}- {$key}: " . formatValue($node['oldValue'], $level)
                . "\n{$indent}+ {$key}: " . formatValue($node['newValue'], $level),
            'nested' => "{$indent}  {$key}: " . stylish($node['children'], $level),
        };
    }, $diff);

    return formatBlock($lines, $depth);
}

function formatValue(mixed $value, int $depth): string
{
    if ($value instanceof stdClass) {
        $level = $depth + 1;
        $indent = str_repeat(' ', $level * INDENT_SIZE);
        $properties = get_object_vars($value);
        $lines = array_map(
            static fn ($key, $item): string => "{$indent}{$key}: " . formatValue($item, $level),
            array_keys($properties),
            $properties
        );

        return formatBlock($lines, $depth);
    }

    return is_string($value) ? $value : json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
}

function formatBlock(array $lines, int $depth): string
{
    $indent = str_repeat(' ', $depth * INDENT_SIZE);

    return implode("\n", ['{', ...$lines, "{$indent}}"]);
}
