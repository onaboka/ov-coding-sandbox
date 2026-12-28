package com.example.sandbox.algorithms.arrays;

import static org.junit.jupiter.api.Assertions.assertArrayEquals;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.params.provider.Arguments.argumentSet;

import java.util.stream.Stream;
import org.junit.jupiter.params.ParameterizedTest;
import org.junit.jupiter.params.provider.Arguments;
import org.junit.jupiter.params.provider.MethodSource;

class TwoSumTest {
    @ParameterizedTest
    @MethodSource("solvableCases")
    void findsIndexes(int[] numbers, int target, int[] expected) {
        assertArrayEquals(expected, new TwoSum().solve(numbers, target));
    }

    static Stream<Arguments> solvableCases() {
        return Stream.of(
                argumentSet("pair at the start", new int[] {4, 9, 20, 31}, 13, new int[] {0, 1}),
                argumentSet("pair at the end", new int[] {1, 5, 8, 14}, 22, new int[] {2, 3}),
                argumentSet("negative numbers", new int[] {-3, 6, -8, 2}, -11, new int[] {0, 2}),
                argumentSet("negative and positive", new int[] {-5, 1, 12, 7}, 2, new int[] {0, 3}),
                argumentSet("duplicate numbers", new int[] {5, 5}, 10, new int[] {0, 1}),
                argumentSet("zeros", new int[] {0, 3, 0}, 0, new int[] {0, 2}));
    }

    @ParameterizedTest
    @MethodSource("unsolvableCases")
    void throwsWhenThereIsNoSolution(int[] numbers, int target) {
        assertThrows(IllegalArgumentException.class, () -> new TwoSum().solve(numbers, target));
    }

    static Stream<Arguments> unsolvableCases() {
        return Stream.of(
                argumentSet("no matching pair", new int[] {1, 2, 3}, 100),
                argumentSet("empty array", new int[] {}, 0),
                argumentSet("one number is not used twice", new int[] {5}, 10));
    }
}
