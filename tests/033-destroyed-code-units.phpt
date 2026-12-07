--TEST--
Code that the engine destroys leaves no unit, also when a closure object has a copy of it
--EXTENSIONS--
turbocov
--INI--
turbocov.collect_paths={PWD}
--FILE--
<?php
/*
 * PHP 8.5 keeps the closure of a constant expression in the constant AST. Each call of the outer closure makes a copy of that code
 * in a closure object, and PHP destroys the copy before the code in the AST. The destructor must find the unit for the last copy.
 * PHP 8.4 cannot parse such a closure, thus it runs a plain closure.
 */
$code = PHP_VERSION_ID >= 80500
    ? '$function = function ($default = static function () { return 1; }) { return $default(); }; return $function();'
    : '$function = function () { return 1; }; return $function();';

function run(string $code): int
{
    $total = 0;

    \turbocov\start();

    for ($i = 0; $i < 50; $i++) {
        $total += eval($code);
    }

    \turbocov\stop();

    return $total;
}

echo run($code), "\n";
$units = \turbocov\get_status()['live_units'];

echo run($code), "\n";
echo run($code), "\n";
echo 'new units: ', \turbocov\get_status()['live_units'] - $units, "\n";
?>
--EXPECT--
50
50
50
new units: 0
