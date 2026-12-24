<?php

namespace Differ\Formatters\Json;

function json(array $diff): string
{
    return json_encode(
        $diff,
        JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION
    );
}
