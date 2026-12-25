<?php

namespace Differ\Parsers;

use JsonException;
use RuntimeException;
use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;

function parse(string $content, string $path): mixed
{
    $fileFormat = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    try {
        return match ($fileFormat) {
            'json' => json_decode($content, flags: JSON_THROW_ON_ERROR),
            'yaml', 'yml' => Yaml::parse($content, Yaml::PARSE_OBJECT_FOR_MAP),
            default => throw new RuntimeException("{$path}: Unsupported file format: {$fileFormat}"),
        };
    } catch (JsonException $error) {
        $message = $error->getMessage();
        throw new RuntimeException("{$path}: Invalid JSON: {$message}", 0, $error);
    } catch (ParseException $error) {
        $message = $error->getMessage();
        throw new RuntimeException("{$path}: Invalid YAML: {$message}", 0, $error);
    }
}
