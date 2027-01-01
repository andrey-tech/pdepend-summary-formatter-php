<?php

/*
 * SPDX-FileCopyrightText: Copyright (c) 2023-2027 andrey-tech <https://github.com/andrey-tech/>
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Test\Functional;

use AndreyTech\Pdepend\Summary\Extractor\Parser;
use Exception;
use PHPUnit\Framework\Attributes\TestWith;
use ReflectionMethod;

use function libxml_clear_errors;
use function libxml_use_internal_errors;

final class ParserTest extends TestCase
{
    public function testMalformedSummaryIsRejected(): void
    {
        $file = $this->getDataFileAbsolutePath('invalid.xml');
        $previous = libxml_use_internal_errors(true);
        try {
            $this->expectException(Exception::class);
            (new Parser())->parse($file);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    #[TestWith([3, 50, 4])]
    #[TestWith([6, 50, 11])]
    public function testCrapRoundsTheCoverageAdjustedScore(int $complexity, int $coverage, int $expected): void
    {
        $method = new ReflectionMethod(Parser::class, 'calculateCRAP');
        self::assertSame($expected, $method->invoke(new Parser(), $complexity, $coverage));
    }

    public function testEmptyTypesArePreservedWithoutAffectingProjectMetrics(): void
    {
        $project = (new Parser())->parse($this->getDataFileAbsolutePath('summary.xml'));

        self::assertSame([], $project->packages[0]->classes);
        self::assertSame([], $project->packages[0]->traits);
        self::assertSame([], $project->packages[1]->classes[0]->methods);
        self::assertSame([], $project->packages[1]->traits[0]->methods);
        self::assertSame(110, $project->packages[1]->classes[1]->methods[0]->crap0);

        $mi = $project->projectMiMetrics;
        self::assertSame(2, $mi->total);
        self::assertSame(66.5, $mi->min);
        self::assertSame(92.5, $mi->max);
        self::assertSame(79.5, $mi->avg);
        self::assertSame(79.5, $mi->median);
        self::assertSame(13.0, $mi->std);
    }
}
