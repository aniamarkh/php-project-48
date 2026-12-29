<?php

namespace Differ\Parsers;

use InvalidArgumentException;
use Symfony\Component\Yaml\Yaml;

function parse(string $content, string $format): object
{
    return match ($format) {
        'json' => json_decode($content, false, 512, JSON_THROW_ON_ERROR),
        'yml', 'yaml' => Yaml::parse($content, Yaml::PARSE_OBJECT_FOR_MAP),
        default => throw new InvalidArgumentException("Unsupported format: {$format}"),
    };
}
