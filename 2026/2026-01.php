<?php

$input = file_get_contents(__DIR__ . '/inputs/2026-01.txt');

$counted = array_count_values(explode("\n", $input));
asort($counted);

$topThree = array_slice($counted, 0, 3, true);
$total = 1;
foreach ($topThree as $key => $value) {
    $total *= $key;
}

echo $total . PHP_EOL;