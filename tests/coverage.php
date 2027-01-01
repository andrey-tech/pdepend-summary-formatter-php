<?php

/*
 * SPDX-FileCopyrightText: Copyright (c) 2023-2027 andrey-tech <https://github.com/andrey-tech/>
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

if (!extension_loaded('xdebug')) {
    return;
}

xdebug_set_filter(XDEBUG_FILTER_CODE_COVERAGE, XDEBUG_PATH_INCLUDE, [dirname(__DIR__) . '/src/']);

$file = getenv('PDEPEND_COVERAGE_FILE');
if (false === $file) {
    return;
}

xdebug_start_code_coverage(XDEBUG_CC_UNUSED | XDEBUG_CC_DEAD_CODE | XDEBUG_CC_BRANCH_CHECK);

register_shutdown_function(static function () use ($file): void {
    $coverage = json_encode(xdebug_get_code_coverage(), JSON_THROW_ON_ERROR);
    file_put_contents($file, $coverage);
});
