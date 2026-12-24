<?php

$report = simplexml_load_file($argv[1]);
$metrics = $report->project->metrics;
$total = (int) $metrics['statements'];
$covered = (int) $metrics['coveredstatements'];
$minimum = (float) $argv[2];
$coverage = $total > 0 ? 100 * $covered / $total : 0;

printf("Line coverage: %.2f%% (minimum: %g%%)\n", $coverage, $minimum);
exit($total === 0 || $coverage < $minimum ? 1 : 0);
