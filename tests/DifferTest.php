<?php

namespace Differ\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

use function Differ\Differ\genDiff;

final class DifferTest extends TestCase
{
    private const FIXTURES = __DIR__ . '/fixtures/';

    #[DataProvider('flatFiles')]
    public function testFlatDiff(string $first, string $second): void
    {
        $expected = <<<'DIFF'
        {
          - follow: false
            host: hexlet.io
          - proxy: 123.234.53.22
          - timeout: 50
          + timeout: 20
          + verbose: true
        }
        DIFF;

        self::assertSame($expected, genDiff(self::FIXTURES . $first, self::FIXTURES . $second));
    }

    public static function flatFiles(): array
    {
        return [
            'JSON' => ['file1.json', 'file2.json'],
            'YAML' => ['file1.yml', 'file2.yaml'],
            'mixed formats' => ['file1.json', 'file2.yaml'],
        ];
    }

    public function testIdenticalFiles(): void
    {
        $expected = <<<'DIFF'
        {
            host: hexlet.io
            timeout: 20
            verbose: true
        }
        DIFF;

        $path = self::FIXTURES . 'file2.json';

        self::assertSame($expected, genDiff($path, $path));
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
