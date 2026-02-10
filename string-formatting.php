<?php

$name = "Alice";
$age = 30;

printf("%s is %d years old.", $name, $age);


$csv = "apple,banana,cherry";
$fruits = explode(",", $csv);                                   //Split a string by a string
var_dump($fruits, implode(", ", $fruits));       //join array in string

$padded = str_pad("Hello", 11, '-', STR_PAD_BOTH);
echo $padded;

var_dump(trim("  Hello, World!   "));