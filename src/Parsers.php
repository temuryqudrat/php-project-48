<?php

namespace Differ\Parsers;

use JsonException;
use RuntimeException;
use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;

function parse(string $content, string $format): mixed
{
    try {
        return match ($format) {
            'json' => json_decode($content, flags: JSON_THROW_ON_ERROR),
            'yaml', 'yml' => Yaml::parse($content, Yaml::PARSE_OBJECT_FOR_MAP),
            default => throw new RuntimeException("Unsupported file format: {$format}"),
        };
    } catch (JsonException $error) {
        throw new RuntimeException('Invalid JSON: ' . $error->getMessage(), 0, $error);
    } catch (ParseException $error) {
        throw new RuntimeException('Invalid YAML: ' . $error->getMessage(), 0, $error);
    }
}
