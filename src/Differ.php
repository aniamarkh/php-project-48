<?php

namespace Differ\Differ;

use RuntimeException;

use function Differ\Parsers\parse;

function readData(string $filepath): array
{
    $content = file_get_contents($filepath);

    if ($content === false) {
        throw new RuntimeException("Cannot read file: {$filepath}");
    }

    $format = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));

    return get_object_vars(parse($content, $format));
}

function stringify($value): string
{
    if (is_bool($value) || $value === null) {
        return json_encode($value, JSON_THROW_ON_ERROR);
    }

    return (string) $value;
}

function genDiff(string $pathToFile1, string $pathToFile2): string
{
    $firstData = readData($pathToFile1);
    $secondData = readData($pathToFile2);
    $keys = array_unique(array_merge(array_keys($firstData), array_keys($secondData)));
    $sortedKeys = $keys;
    asort($sortedKeys, SORT_STRING);

    $lines = array_map(function ($key) use ($firstData, $secondData): string {
        if (!array_key_exists($key, $firstData)) {
            return "  + {$key}: " . stringify($secondData[$key]);
        }

        if (!array_key_exists($key, $secondData)) {
            return "  - {$key}: " . stringify($firstData[$key]);
        }

        if ($firstData[$key] === $secondData[$key]) {
            return "    {$key}: " . stringify($firstData[$key]);
        }

        return "  - {$key}: " . stringify($firstData[$key])
            . "\n  + {$key}: " . stringify($secondData[$key]);
    }, $sortedKeys);

    return implode("\n", ['{', ...$lines, '}']);
}
