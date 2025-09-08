<?php
// echo "hello world, hi how are you";
// print "hello world";

$name = "John";
$number = 123.123;
$isHome = true;

// open file for writing
$file = fopen("tst.txt", "w");

// array of names
$names = ["john", "john", "jonh"];

// print variables
print($name . "<br>");
print($number . "<br>");
print($isHome . "<br>");

// print array
print_r($names);

// print file resource (not very readable, but just for testing)
print_r($file);

// close the file
fclose($file);
?>
