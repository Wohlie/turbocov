--TEST--
After a second PHP thread started, the owner thread does not give probes to code when it runs
--EXTENSIONS--
turbocov
parallel
--INI--
turbocov.collect_paths={PWD}/../fixtures
--FILE--
<?php
$runtime = new \parallel\Runtime();
$runtime->run(static function (): void {})->value();

$units = \turbocov\get_status()['live_units'];

require __DIR__ . '/../fixtures/functions.php';
echo 'second(2): ', second(2), "\n";
echo 'new units: ', \turbocov\get_status()['live_units'] - $units, "\n";

$runtime->close();
?>
--EXPECT--
second(2): 1
new units: 0
