<?php

/*
 * SPDX-FileCopyrightText: Copyright (c) 2023-2027 andrey-tech <https://github.com/andrey-tech/>
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Test\Functional;

use AndreyTech\Pdepend\Summary\Formatter\Colorizer;

final class ColorizerTest extends TestCase
{
    public function testColorAndStyleApplyAtTheLowerBound(): void
    {
        $config['colorizer']['metrics']['method']['cogc'] = ['red+bold' => [16, null]];
        $colorizer = new Colorizer($config);

        self::assertSame('<fg=red;options=bold>16</>', $colorizer->colorizeMethodMetric('cogc', 16));
        self::assertSame(['red' => 1], $colorizer->getFgTagStats());
    }

    public function testValueOutsideConfiguredRangesHasNoColor(): void
    {
        $config['colorizer']['metrics']['method']['cogc'] = ['red+bold' => [16, null]];
        $colorizer = new Colorizer($config);

        self::assertSame('15', $colorizer->colorizeMethodMetric('cogc', 15));
        self::assertSame([], $colorizer->getFgTagStats());
    }
}
