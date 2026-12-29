<?php

namespace Differ\Formatters;

use InvalidArgumentException;

function stringify($value): string
{
    if (is_bool($value) || $value === null) {
        return json_encode($value, JSON_THROW_ON_ERROR);
    }

    return (string) $value;
}

function formatStylish(array $diff): string
{
    $lines = array_map(function (array $node): string {
        $key = $node['key'];

        return match ($node['type']) {
            'added' => "  + {$key}: " . stringify($node['value']),
            'removed' => "  - {$key}: " . stringify($node['value']),
            'unchanged' => "    {$key}: " . stringify($node['value']),
            'changed' => "  - {$key}: " . stringify($node['oldValue'])
                . "\n  + {$key}: " . stringify($node['newValue']),
        };
    }, $diff);

    return implode("\n", ['{', ...$lines, '}']);
}

function format(array $diff, string $formatName): string
{
    return match ($formatName) {
        'stylish' => formatStylish($diff),
        default => throw new InvalidArgumentException("Unknown output format: {$formatName}"),
    };
}
