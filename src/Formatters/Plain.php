<?php

namespace Differ\Formatters\Plain;

function plain(array $diff, string $prefix = ''): string
{
    $lines = array_map(static function (array $node) use ($prefix): string {
        $path = $prefix . $node['key'];
        $property = "Property '{$path}'";

        return match ($node['type']) {
            'added' => "{$property} was added with value: " . formatValue($node['value']),
            'removed' => "{$property} was removed",
            'changed' => "{$property} was updated. From " . formatValue($node['oldValue'])
                . ' to ' . formatValue($node['newValue']),
            'nested' => plain($node['children'], "{$path}."),
            'unchanged' => '',
        };
    }, $diff);

    return implode("\n", array_filter($lines));
}

function formatValue(mixed $value): string
{
    return match (true) {
        is_array($value), is_object($value) => '[complex value]',
        is_string($value) => "'{$value}'",
        default => json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION),
    };
}
