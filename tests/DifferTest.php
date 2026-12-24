<?php

namespace Differ\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

use function Differ\Differ\genDiff;

final class DifferTest extends TestCase
{
    private const FIXTURES = __DIR__ . '/fixtures/';

    #[DataProvider('nestedFiles')]
    public function testNestedStylishDiff(string $first, string $second): void
    {
        $expected = file_get_contents(self::FIXTURES . 'stylish.txt');
        $actual = genDiff(self::FIXTURES . $first, self::FIXTURES . $second, 'stylish');

        self::assertSame($expected, $actual . "\n");
    }

    public static function nestedFiles(): array
    {
        return [
            'JSON' => ['file1.json', 'file2.json'],
            'YAML' => ['file1.yml', 'file2.yaml'],
            'mixed formats' => ['file1.json', 'file2.yaml'],
        ];
    }

    public function testMissingFile(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Unable to read file');

        genDiff(self::FIXTURES . 'missing.json', self::FIXTURES . 'file2.json');
    }

    public function testInvalidJson(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Invalid JSON');

        genDiff(self::FIXTURES . 'invalid.json', self::FIXTURES . 'file2.json');
    }

    public function testInvalidYaml(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Invalid YAML');

        genDiff(self::FIXTURES . 'invalid.yaml', self::FIXTURES . 'file2.yaml');
    }

    public function testJsonMustContainAnObject(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Both files must contain mappings');

        genDiff(self::FIXTURES . 'file1.json', self::FIXTURES . 'list.json');
    }
}
