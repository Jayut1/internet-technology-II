<?php
// operators.php

// Part (a) Arithmetic Operators
$num1 = 20;
$num2 = 6;

echo "Sum: " . ($num1 + $num2) . "<br>";
echo "Difference: " . ($num1 - $num2) . "<br>";
echo "Product: " . ($num1 * $num2) . "<br>";
echo "Division: " . ($num1 / $num2) . "<br>";
echo "Modulus: " . ($num1 % $num2) . "<br><br>";

// Part (b) Assignment Operators
$value = 10;
echo "Initial value: $value<br>";

$value += 5;
echo "After += 5: $value<br>";

$value -= 3;
echo "After -= 3: $value<br>";

$value *= 2;
echo "After *= 2: $value<br>";

$value /= 4;
echo "After /= 4: $value<br>";

$value %= 3;
echo "After %= 3: $value<br><br>";

// Part (c) Logical Operators
$number = 50;

if ($number >= 1 && $number <= 100 && $number % 2 == 0) {
    echo "$number is between 1 and 100 and even.";
} else {
    echo "$number does not satisfy the condition.";
}
?>
