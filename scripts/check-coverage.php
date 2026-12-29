<?php

$reportPath = $argv[1];
$minimum = $argv[2];

if (!is_numeric($minimum) || (float) $minimum < 0 || (float) $minimum > 100) {
    throw new RuntimeException('COVERAGE_MIN must be between 0 and 100.');
}

$report = simplexml_load_file($reportPath);

if ($report === false || !isset($report->project->metrics['statements'])) {
    throw new RuntimeException('Cannot read coverage metrics.');
}

$metrics = $report->project->metrics;
$total = (int) $metrics['statements'];
$covered = (int) $metrics['coveredstatements'];

if ($total <= 0 || !isset($metrics['coveredstatements']) || $covered < 0 || $covered > $total) {
    throw new RuntimeException('Coverage report contains invalid metrics.');
}

$coverage = $covered / $total * 100;
printf("Line coverage: %.2f%% (minimum: %.2f%%)\n", $coverage, (float) $minimum);

if ($coverage < (float) $minimum) {
    exit(1);
}
