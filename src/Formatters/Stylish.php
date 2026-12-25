<?php

namespace Differ\Formatters\Stylish;

use stdClass;

const INDENT_SIZE = 4;

function stylish(array $diff, int $depth = 0): string
{
    $level = $depth + 1;
    $indent = str_repeat(' ', $level * INDENT_SIZE - 2);
    $lines = array_map(static function (array $node) use ($indent, $level): string {
        $key = $node['key'];

        if ($node['type'] === 'changed') {
            $oldValue = formatValue($node['oldValue'], $level);
            $newValue = formatValue($node['newValue'], $level);

            return "{$indent}- {$key}: {$oldValue}\n{$indent}+ {$key}: {$newValue}";
        }

        $marker = match ($node['type']) {
            'added' => '+',
            'removed' => '-',
            'unchanged', 'nested' => ' ',
        };
        $value = $node['type'] === 'nested'
            ? stylish($node['children'], $level)
            : formatValue($node['value'], $level);

        return "{$indent}{$marker} {$key}: {$value}";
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
            static function (int|string $key, mixed $item) use ($indent, $level): string {
                $formatted = formatValue($item, $level);

                return "{$indent}{$key}: {$formatted}";
            },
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
