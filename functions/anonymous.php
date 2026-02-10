<?php

$greet = function ($name) {
    return "Hello, $name\n";
};

echo $greet("David");


$numbers = [1, 2, 3];
$squared = array_map(function ($n) {
    return $n * $n;
}, $numbers);

var_dump($numbers, $squared);


$message = "Bye";
$greet2 = function ($name) use(&$message) {            //to able to change the value of this variable by reference using &
    $message = $message . "!";
    return "$message, $name\n";
};

echo $greet2("David");
echo $message . "\n";