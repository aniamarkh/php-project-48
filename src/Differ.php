<?php

namespace Differ\Differ;

use RuntimeException;

use function Differ\Formatters\format;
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

function buildDiff(array $firstData, array $secondData): array
{
    $keys = array_unique(array_merge(array_keys($firstData), array_keys($secondData)));
    sort($keys, SORT_STRING);

    return array_map(function ($key) use ($firstData, $secondData): array {
        if (!array_key_exists($key, $firstData)) {
            return ['key' => $key, 'type' => 'added', 'value' => $secondData[$key]];
        }

        if (!array_key_exists($key, $secondData)) {
            return ['key' => $key, 'type' => 'removed', 'value' => $firstData[$key]];
        }

        if (is_object($firstData[$key]) && is_object($secondData[$key])) {
            return [
                'key' => $key,
                'type' => 'nested',
                'children' => buildDiff(get_object_vars($firstData[$key]), get_object_vars($secondData[$key])),
            ];
        }

        if ($firstData[$key] === $secondData[$key]) {
            return ['key' => $key, 'type' => 'unchanged', 'value' => $firstData[$key]];
        }

        return [
            'key' => $key,
            'type' => 'changed',
            'oldValue' => $firstData[$key],
            'newValue' => $secondData[$key],
        ];
    }, $keys);
}

function genDiff(string $pathToFile1, string $pathToFile2, string $formatName = 'stylish'): string
{
    $firstData = readData($pathToFile1);
    $secondData = readData($pathToFile2);
    $diff = buildDiff($firstData, $secondData);

    return format($diff, $formatName);
}
