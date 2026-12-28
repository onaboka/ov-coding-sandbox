# 0001. Two Sum

[Two Sum on LeetCode](https://leetcode.com/problems/two-sum/)

## Task

You have a list of whole numbers and a target. Find two different positions in the list
whose numbers add up to the target, and return these positions (counting from 0).

Example: for `[4, 9, 20, 31]` and target `13`, the answer is `[0, 1]`, because `4 + 9 = 13`.

If there is no such pair, our code throws an exception.

## Idea

Go through the list once and remember each number and its position in a hash map.

For each number:

1. Calculate the number we need: `target - number`.
2. If the needed number is already in the map, return its position and the current position.
3. If not, save the current number and its position in the map.

We check the map before we save the current number. This way, we never use the same position
twice, and duplicate numbers such as `[5, 5]` with target `10` still work.

## Complexity

- **Time:** O(n) on average. We visit each number once, and a hash map lookup takes O(1) on average.
- **Space:** O(n). In the worst case, we save almost all the numbers in the map.

## Code

- PHP: [code](../../../../php/src/Algorithms/Arrays/TwoSum.php), [tests](../../../../php/tests/Algorithms/Arrays/TwoSumTest.php)
- Java: [code](../../../../java/src/main/java/com/example/sandbox/algorithms/arrays/TwoSum.java), [tests](../../../../java/src/test/java/com/example/sandbox/algorithms/arrays/TwoSumTest.java)
