<?php

declare(strict_types=1);

namespace Sandbox\Algorithms\Arrays;

use InvalidArgumentException;

final class TwoSum
{
    /**
     * @param list<int> $numbers
     * @return array{int, int} indexes of the two numbers, smaller index first
     */
    public function solve(array $numbers, int $target): array
    {
        $indexByNumber = [];

        foreach ($numbers as $index => $number) {
            $complement = $target - $number;

            if (isset($indexByNumber[$complement])) {
                return [$indexByNumber[$complement], $index];
            }

            $indexByNumber[$number] = $index;
        }

        throw new InvalidArgumentException('No two numbers add up to the target.');
    }
}
