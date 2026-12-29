<?php

namespace Differ\Tests;

use JsonException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function Differ\Differ\genDiff;

final class DifferTest extends TestCase
{
    #[DataProvider('diffProvider')]
    public function testGenDiff(string $firstFile, string $secondFile, string $expectedFile): void
    {
        $fixtures = __DIR__ . '/fixtures/';
        $expected = rtrim(file_get_contents($fixtures . $expectedFile), "\r\n");

        $actual = genDiff($fixtures . $firstFile, $fixtures . $secondFile);

        $this->assertSame($expected, $actual);
    }

    public static function diffProvider(): array
    {
        return [
            'added, removed, changed and unchanged keys' => ['file1.json', 'file2.json', 'flat.diff'],
            'flat YAML files' => ['file1.yml', 'file2.yaml', 'flat.diff'],
            'same data in JSON and YAML' => ['file1.json', 'file1.yml', 'same.diff'],
            'reversed files' => ['file2.json', 'file1.json', 'reversed.diff'],
            'same data in a different order' => ['file1.json', 'reordered.json', 'same.diff'],
            'empty files' => ['empty.json', 'empty.json', 'empty.diff'],
            'null, booleans and strict value comparison' => ['types1.json', 'types2.json', 'types.diff'],
        ];
    }

    public function testRelativePaths(): void
    {
        $originalDirectory = getcwd();
        $expected = rtrim(file_get_contents(__DIR__ . '/fixtures/flat.diff'), "\r\n");
        chdir(__DIR__);

        try {
            $actual = genDiff('fixtures/file1.json', 'fixtures/file2.json');

            $this->assertSame($expected, $actual);
        } finally {
            chdir($originalDirectory);
        }
    }

    public function testInvalidJson(): void
    {
        $this->expectException(JsonException::class);

        genDiff(__DIR__ . '/fixtures/invalid.json', __DIR__ . '/fixtures/file2.json');
    }
}
