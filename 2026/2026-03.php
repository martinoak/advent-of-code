
<?php

$input = file_get_contents(__DIR__ . '/inputs/2026-03.txt');

$oneLineGrid = explode("\n", $input);
$trees = [];

foreach ($oneLineGrid as $i => $line) {
    for ($j = 0; $j < strlen($line); $j++) {
        if ($line[$j] === '#') {
            $trees[$i][$j] = '#';
        }
    }
}

$squareCount = 0;
foreach ($trees as $i => $row) {
    foreach ($row as $j => $tree) {
        foreach ($row as $k => $otherTree) {
            $distance = $k - $j;
            if ($distance > 0 && isset($trees[$i + $distance][$j]) && isset($trees[$i + $distance][$k])) {
                $squareCount++;
            }
        }
    }
}

echo "Squares count: " . $squareCount . "\n";
