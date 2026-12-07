<?php

$input = file_get_contents(__DIR__ . '/inputs/2026-02.txt');

$waypoints = ['r', 'o', 'y', 'g', 'b', 'v'];
$rearranged = ['r', 'v', 'b', 'g', 'y', 'o'];

$inputArr = str_split($input);
usort($inputArr, function ($a, $b) use ($waypoints, $rearranged) {
    $aIndex = array_search($a, $rearranged);
    $bIndex = array_search($b, $rearranged);
    return $aIndex <=> $bIndex;
});

var_dump($inputArr);

$start = 'r';

$steps = 0;
foreach ($inputArr as $nextWaypoint) {
    $currentIndex = array_search($start, $waypoints);
    $nextIndex = array_search($nextWaypoint, $waypoints);

    $steps += $nextIndex <= $currentIndex ?
        abs(($nextIndex + 6) - $currentIndex) :
        abs($nextIndex - $currentIndex);
    $start = $nextWaypoint;
}

echo $steps . "\n";
