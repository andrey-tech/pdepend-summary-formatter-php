<?php

/*
 * SPDX-FileCopyrightText: Copyright (c) 2023-2027 andrey-tech <https://github.com/andrey-tech/>
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Test\Functional;

use AndreyTech\Pdepend\Summary\Extractor\Parser;
use AndreyTech\Pdepend\Summary\Formatter\Colorizer;
use AndreyTech\Pdepend\Summary\Formatter\Renderer;
use Symfony\Component\Console\Output\BufferedOutput;

use function preg_replace;
use function str_repeat;

final class RendererTest extends TestCase
{
    public function testTraitTableAndRoundedMetrics(): void
    {
        $project = (new Parser())->parse($this->getDataFileAbsolutePath('summary.xml'));
        $output = new BufferedOutput();
        (new Renderer(new Colorizer()))->render($project, $output);
        $text = $output->fetch();

        self::assertStringStartsWith('FILE: HasId.php' . PHP_EOL . '+' . str_repeat('-', 27) . '+', $text);
        self::assertStringContainsString(PHP_EOL . PHP_EOL . 'FILE: Order.php', $text);
        self::assertStringEndsWith(PHP_EOL . PHP_EOL, $text);

        $rows = (string) preg_replace('/ +/', ' ', $text);
        self::assertStringContainsString('| TRAIT | wmc | cbo | cis | npm | vars |', $rows);
        self::assertStringContainsString('| HasId | 1 | 2 | 3 | 4 | 5 |', $rows);
        self::assertStringContainsString('| getId | 10 | 1 | 1 | - | 2 | 0 | 0 | 0 | 9 |', $rows);
        self::assertStringContainsString('| 2026-03-29T11:20:16 | 10 | 16 | 21 | 5 | 16 |', $rows);
    }

    public function testLongNamesWrapAtFiftyCharacters(): void
    {
        $project = (new Parser())->parse($this->getDataFileAbsolutePath('summary.xml'));
        $package = $project->packages[0];
        $package->classes[0]->name = str_repeat('C', 51);
        $package->traits[0]->name = str_repeat('T', 51);
        $package->traits[0]->methods[0]->name = str_repeat('M', 51);

        $output = new BufferedOutput();
        (new Renderer(new Colorizer()))->render($project, $output);
        $text = $output->fetch();

        foreach (['C', 'T', 'M'] as $letter) {
            self::assertStringContainsString('| ' . str_repeat($letter, 50) . ' |', $text);
        }
    }

    public function testDecoratedHeadersAreBoldAndWhite(): void
    {
        $project = (new Parser())->parse($this->getDataFileAbsolutePath('summary.xml'));
        $output = new BufferedOutput(decorated: true);
        (new Renderer(new Colorizer()))->render($project, $output);

        $header = $output->getFormatter()->format('<fg=white;bg=default;options=bold> wmc </>');
        self::assertStringContainsString($header, $output->fetch());
    }
}
