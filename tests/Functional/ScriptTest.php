<?php

/**
 * @author    andrey-tech
 * @copyright 2025-2026 andrey-tech
 * @link      https://github.com/andrey-tech/
 * @license   MIT
 */

declare(strict_types=1);

namespace Test\Functional;

use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Component\Process\Process;

use function preg_replace;
use function realpath;
use function sprintf;
use function substr_count;

final class ScriptTest extends TestCase
{
    private const SCRIPT_FILE = __DIR__ . '/../../bin/pdepend-summary-formatter';
    private const CONFIG_FILE = __DIR__ . '/../../config/pdepend-summary-formatter.yml.dist';

    public function testSuccessRedNoColors(): void
    {
        $process = $this->runProcess([
            '--no-color',
            sprintf('--config-file=%s', (string) realpath(self::CONFIG_FILE)),
            $this->getDataFileAbsolutePath('summary-red.xml')
        ]);

        self::assertStringContainsString(
            $this->getDataFileContents('success-red.txt'),
            $process->getOutput()
        );

        self::assertStringContainsString('Exit code:', $process->getOutput());
        self::assertStringContainsString('Time:', $process->getOutput());
        self::assertStringContainsString('Memory:', $process->getOutput());

        self::assertSame(2, $process->getExitCode());
        self::assertEmpty($process->getErrorOutput());
    }

    public function testSuccessYellowNoColors(): void
    {
        $process = $this->runProcess([
            '--no-color',
            sprintf('--config-file=%s', (string) realpath(self::CONFIG_FILE)),
            $this->getDataFileAbsolutePath('summary-yellow.xml')
        ]);

        self::assertStringContainsString(
            $this->getDataFileContents('success-yellow.txt'),
            $process->getOutput()
        );

        self::assertStringContainsString('Exit code:', $process->getOutput());
        self::assertStringContainsString('Time:', $process->getOutput());
        self::assertStringContainsString('Memory:', $process->getOutput());

        self::assertSame(3, $process->getExitCode());
        self::assertEmpty($process->getErrorOutput());
    }

    public function testSuccessGreenNoColors(): void
    {
        $process = $this->runProcess([
            '--no-color',
            sprintf('--config-file=%s', (string) realpath(self::CONFIG_FILE)),
            $this->getDataFileAbsolutePath('summary-green.xml')
        ]);

        self::assertStringContainsString(
            $this->getDataFileContents('success-green.txt'),
            $process->getOutput()
        );

        self::assertStringContainsString('Exit code:', $process->getOutput());
        self::assertStringContainsString('Time:', $process->getOutput());
        self::assertStringContainsString('Memory:', $process->getOutput());

        self::assertSame(0, $process->getExitCode());
        self::assertEmpty($process->getErrorOutput());
    }

    public function testMethodTablesShowDashForMissingCognitiveComplexity(): void
    {
        $process = $this->runProcess([
            '--no-color',
            sprintf('--config-file=%s', (string) realpath(self::CONFIG_FILE)),
            $this->getDataFileAbsolutePath('summary-cogc.xml')
        ]);

        self::assertSame(3, $process->getExitCode());
        self::assertEmpty($process->getErrorOutput());

        $output = (string) preg_replace('/ +/', ' ', $process->getOutput());
        self::assertSame(3, substr_count($output, '| cogc |'));
        self::assertSame(3, substr_count($output, '| METHOD | mi | ccn | ccn2 | cogc | crap0 |'));
        self::assertStringContainsString('| getName | 80 | 1 | 1 | 0 | 2 |', $output);
        self::assertStringContainsString('| reset | 80 | 1 | 1 | - | 2 |', $output);
        self::assertStringContainsString('| accept | 80 | 2 | 3 | 15 | 12 |', $output);
        self::assertStringContainsString('| getId | 80 | 1 | 1 | - | 2 | 1 |', $output);
    }

    #[TestWith([11, 0])]
    #[TestWith([12, 3])]
    #[TestWith([16, 2])]
    public function testCognitiveComplexityThresholds(int $score, int $exitCode): void
    {
        $process = $this->runProcess([
            '--no-color',
            sprintf('--config-file=%s', (string) realpath(self::CONFIG_FILE)),
            $this->getDataFileAbsolutePath(sprintf('summary-cogc-%d.xml', $score))
        ]);

        self::assertSame($exitCode, $process->getExitCode());
        self::assertEmpty($process->getErrorOutput());
        self::assertStringContainsString(
            sprintf('| accept | 80 | 2 | 3 | %d | 12 |', $score),
            (string) preg_replace('/ +/', ' ', $process->getOutput())
        );
    }

    public function testProjectWithoutMethodsShowsDashesForMaintainability(): void
    {
        $process = $this->runProcess([
            '--no-color',
            sprintf('--config-file=%s', (string) realpath(self::CONFIG_FILE)),
            $this->getDataFileAbsolutePath('summary-empty.xml')
        ]);

        self::assertSame(0, $process->getExitCode());
        self::assertEmpty($process->getErrorOutput());
        self::assertStringContainsString(
            '| 2026-03-29T11:20:16 | - | - | - | - | - | 0 | 0 |',
            (string) preg_replace('/ +/', ' ', $process->getOutput())
        );
    }

    /**
     * @param list<string> $options
     */
    private function runProcess(array $options = []): Process
    {
        $process = new Process([
            'php',
            self::SCRIPT_FILE,
            ...$options
        ]);

        $process->setTimeout(10);
        $process->run();

        return $process;
    }
}
