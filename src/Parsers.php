<?php

namespace Differ\Parsers;

use RuntimeException;

function parseFile(string $filepath)
{
    $content = file_get_contents($filepath);

    if ($content === false) {
        throw new RuntimeException("Cannot read file: {$filepath}");
    }

    return json_decode($content, false, 512, JSON_THROW_ON_ERROR);
}
