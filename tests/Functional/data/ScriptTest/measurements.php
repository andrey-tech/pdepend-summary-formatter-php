<?php

/**
 * @author    andrey-tech
 * @copyright 2027 andrey-tech
 * @link      https://github.com/andrey-tech/
 * @license   MIT
 */

declare(strict_types=1);

if (!function_exists('microtime')) {
    function microtime(bool $as_float = false): float
    {
        static $time = 10.0;
        $now = $time;
        $time = (float) getenv('PDEPEND_TEST_END_TIME');

        return $now;
    }
}

if (!function_exists('memory_get_peak_usage')) {
    function memory_get_peak_usage(bool $real_usage = false): int
    {
        return (int) getenv('PDEPEND_TEST_PEAK_BYTES');
    }
}
