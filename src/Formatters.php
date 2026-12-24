<?php

namespace Differ\Formatters;

use RuntimeException;

use function Differ\Formatters\Plain\plain;
use function Differ\Formatters\Stylish\stylish;

function formatDiff(array $diff, string $format): string
{
    return match ($format) {
        'stylish' => stylish($diff),
        'plain' => plain($diff),
        default => throw new RuntimeException("Unsupported report format: {$format}"),
    };
}
