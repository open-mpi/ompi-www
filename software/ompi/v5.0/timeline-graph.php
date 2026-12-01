<?php
$topdir = "../../..";
include_once("$topdir/includes/timeline-graph.inc");

$vpos = 0;
$graph = 0;
$data = array();

# Oldest milestone date
$first_date = "2021-03-11";

# The graph needs about a year time span for the title to display properly.
# So pick either a year beyond the first date or 90 days beyond now,
# whichever is greater.

# 3 months from today
$ts1 = time() + (90 * 24 * 60 * 60);
# 1 year beyond the first date (this i
$ts2 = mktime(0, 0, 0, 3, 11, 2022);
# 1 month before the first date:
$series_start = new DateTime($first_date);
$series_start->modify("-1 month");

$ts = (int) max($ts1, $ts2);
$beyond_end_date = strftime("%Y-%m-%d", $ts);

//////////////////////////////////////////////////////////////////////////
// v5.0 release series
series("v5.0 series", $series_start->format("Y-m-d"), $beyond_end_date, $data, $vpos, $graph);
milestone("branch from main", "2021-03-11", $data, $vpos);
milestone("v5.0.0", "2023-10-26", $data, $vpos);
milestone("v5.0.1", "2023-12-20", $data, $vpos);
milestone("v5.0.2", "2024-02-06", $data, $vpos);
milestone("v5.0.3", "2024-04-09", $data, $vpos);
milestone("v5.0.4", "2024-07-19", $data, $vpos);
milestone("v5.0.5", "2024-07-23", $data, $vpos);
milestone("v5.0.6", "2024-11-15", $data, $vpos);
milestone("v5.0.7", "2025-02-14", $data, $vpos);
milestone("v5.0.8", "2025-06-02", $data, $vpos);
milestone("v5.0.9", "2025-10-29", $data, $vpos);
milestone("v5.0.10", "2026-02-24", $data, $vpos);
milestone("v5.0.11", "2026-09-17", $data, $vpos);
milestone("v5.0.12rc1", "2026-11-23", $data, $vpos);

// Party on
$graph->CreateSimple($data);
$graph->Stroke();
