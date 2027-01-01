<?php

/**
 * @author    andrey-tech
 * @copyright 2026 andrey-tech
 * @link      https://github.com/andrey-tech/
 * @license   MIT
 */

declare(strict_types=1);

namespace Test\Functional;

use AndreyTech\Pdepend\Summary\Extractor\Parser;

final class ParserTest extends TestCase
{
    public function testEmptyTypesArePreservedWithoutAffectingProjectMetrics(): void
    {
        $project = (new Parser())->parse($this->getDataFileAbsolutePath('summary.xml'));

        self::assertSame([], $project->packages[0]->classes);
        self::assertSame([], $project->packages[0]->traits);
        self::assertSame([], $project->packages[1]->classes[0]->methods);
        self::assertSame([], $project->packages[1]->traits[0]->methods);

        $mi = $project->projectMiMetrics;
        self::assertSame(2, $mi->total);
        self::assertSame(66.5, $mi->min);
        self::assertSame(92.5, $mi->max);
        self::assertSame(79.5, $mi->avg);
        self::assertSame(79.5, $mi->median);
        self::assertSame(13.0, $mi->std);
    }
}
