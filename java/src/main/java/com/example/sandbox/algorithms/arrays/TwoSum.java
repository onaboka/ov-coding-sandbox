package com.example.sandbox.algorithms.arrays;

import java.util.HashMap;
import java.util.Map;

public final class TwoSum {
    /** Returns the indexes of the two numbers, smaller index first. */
    public int[] solve(int[] numbers, int target) {
        Map<Integer, Integer> indexByNumber = new HashMap<>();

        for (int index = 0; index < numbers.length; index++) {
            Integer complementIndex = indexByNumber.get(target - numbers[index]);

            if (complementIndex != null) {
                return new int[] {complementIndex, index};
            }

            indexByNumber.put(numbers[index], index);
        }

        throw new IllegalArgumentException("No two numbers add up to the target.");
    }
}
