<?php

$input = file_get_contents(__DIR__ . '/inputs/2026-02.txt');

$waypoints = ['r', 'o', 'y', 'g', 'b', 'v'];
$start = 'r';

$steps = 0;
foreach (str_split($input) as $nextWaypoint) {
    $currentIndex = array_search($start, $waypoints);
    $nextIndex = array_search($nextWaypoint, $waypoints);

    $steps += $nextIndex <= $currentIndex ?
        abs(($nextIndex + 6) - $currentIndex) :
        abs($nextIndex - $currentIndex);
    $start = $nextWaypoint;
}

echo $steps . "\n";
