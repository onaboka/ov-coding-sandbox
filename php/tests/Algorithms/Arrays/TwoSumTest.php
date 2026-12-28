<?php

declare(strict_types=1);

namespace Sandbox\Tests\Algorithms\Arrays;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Sandbox\Algorithms\Arrays\TwoSum;

final class TwoSumTest extends TestCase
{
    /**
     * @param list<int> $numbers
     * @param array{int, int} $expected
     */
    #[DataProvider('solvableCases')]
    public function testFindsIndexes(array $numbers, int $target, array $expected): void
    {
        self::assertSame($expected, (new TwoSum())->solve($numbers, $target));
    }

    /** @return array<string, array{list<int>, int, array{int, int}}> */
    public static function solvableCases(): array
    {
        return [
            'pair at the start' => [[4, 9, 20, 31], 13, [0, 1]],
            'pair at the end' => [[1, 5, 8, 14], 22, [2, 3]],
            'negative numbers' => [[-3, 6, -8, 2], -11, [0, 2]],
            'negative and positive' => [[-5, 1, 12, 7], 2, [0, 3]],
            'duplicate numbers' => [[5, 5], 10, [0, 1]],
            'zeros' => [[0, 3, 0], 0, [0, 2]],
        ];
    }

    /** @param list<int> $numbers */
    #[DataProvider('unsolvableCases')]
    public function testThrowsWhenThereIsNoSolution(array $numbers, int $target): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TwoSum())->solve($numbers, $target);
    }

    /** @return array<string, array{list<int>, int}> */
    public static function unsolvableCases(): array
    {
        return [
            'no matching pair' => [[1, 2, 3], 100],
            'empty array' => [[], 0],
            'one number is not used twice' => [[5], 10],
        ];
    }
}
