<?php

namespace Differ\Formatters;

use InvalidArgumentException;

function renderBlock(array $lines, int $depth): string
{
    $indent = str_repeat(' ', $depth * 4);

    return implode("\n", ['{', ...$lines, $indent . '}']);
}

function stringify($value, int $depth): string
{
    if (is_object($value)) {
        $fields = get_object_vars($value);
        $keys = array_keys($fields);
        sort($keys, SORT_STRING);
        $indent = str_repeat(' ', ($depth + 1) * 4);
        $lines = array_map(
            fn ($key) => "{$indent}{$key}: " . stringify($fields[$key], $depth + 1),
            $keys
        );

        return renderBlock($lines, $depth);
    }

    if (is_array($value) || is_bool($value) || $value === null) {
        return json_encode($value, JSON_THROW_ON_ERROR);
    }

    return (string) $value;
}

function formatStylish(array $diff, int $depth = 0): string
{
    $level = $depth + 1;
    $indent = str_repeat(' ', $level * 4 - 2);
    $lines = array_map(function (array $node) use ($indent, $level): string {
        $key = $node['key'];

        return match ($node['type']) {
            'nested' => "{$indent}  {$key}: " . formatStylish($node['children'], $level),
            'added' => "{$indent}+ {$key}: " . stringify($node['value'], $level),
            'removed' => "{$indent}- {$key}: " . stringify($node['value'], $level),
            'unchanged' => "{$indent}  {$key}: " . stringify($node['value'], $level),
            'changed' => "{$indent}- {$key}: " . stringify($node['oldValue'], $level)
                . "\n{$indent}+ {$key}: " . stringify($node['newValue'], $level),
        };
    }, $diff);

    return renderBlock($lines, $depth);
}

function format(array $diff, string $formatName): string
{
    return match ($formatName) {
        'stylish' => formatStylish($diff),
        default => throw new InvalidArgumentException("Unknown output format: {$formatName}"),
    };
}
