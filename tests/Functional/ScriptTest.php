<?php

/*
 * SPDX-FileCopyrightText: Copyright (c) 2023-2027 andrey-tech <https://github.com/andrey-tech/>
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Test\Functional;

use AndreyTech\Pdepend\Summary\Formatter\Application;
use Infection\StreamWrapper\IncludeInterceptor;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Runner\CodeCoverage;
use PHPUnit\TextUI\Configuration\Registry;
use RuntimeException;
use SebastianBergmann\CodeCoverage\Data\RawCodeCoverageData;
use Symfony\Component\Process\Process;

use function bin2hex;
use function class_exists;
use function file_get_contents;
use function ini_get;
use function is_file;
use function json_decode;
use function mkdir;
use function preg_replace;
use function random_bytes;
use function realpath;
use function rmdir;
use function sprintf;
use function substr_count;
use function sys_get_temp_dir;
use function tempnam;
use function unlink;

final class ScriptTest extends TestCase
{
    private const SCRIPT_FILE = __DIR__ . '/../../bin/pdepend-summary-formatter';
    private const CONFIG_FILE = __DIR__ . '/../../config/pdepend-summary-formatter.yml.dist';

    #[TestWith([10.01225, 2_359_296, 'Exit code: 2, Time: 12 ms, Memory: 2 MiB'])]
    #[TestWith([10.01275, 2_883_584, 'Exit code: 2, Time: 13 ms, Memory: 3 MiB'])]
    public function testStatisticsRoundMillisecondsAndMebibytes(float $endTime, int $bytes, string $expected): void
    {
        $process = $this->runProcess([
            '--no-color',
            '--config-file=' . self::CONFIG_FILE,
            $this->getDataFileAbsolutePath('summary-red.xml')
        ], stats: [
            'PDEPEND_TEST_END_TIME' => (string) $endTime,
            'PDEPEND_TEST_PEAK_BYTES' => (string) $bytes,
        ]);

        self::assertEmpty($process->getErrorOutput());
        self::assertSame(2, $process->getExitCode());
        self::assertStringEndsWith($expected . PHP_EOL, $process->getOutput());
    }

    public function testSuccessRedNoColors(): void
    {
        $summary = $this->getDataFileAbsolutePath('summary-red.xml');
        $process = $this->runProcess([
            '--no-color',
            sprintf('--config-file=%s', (string) realpath(self::CONFIG_FILE)),
            $summary
        ]);

        self::assertIsCallable([new Application(), 'doRun']);
        self::assertStringStartsWith(
            'Starting pdepend-summary-formatter...' . PHP_EOL .
            sprintf('Parsing summary file "%s"...', $summary) . PHP_EOL .
            'Rendering results to console...' . PHP_EOL . PHP_EOL,
            $process->getOutput()
        );
        self::assertStringNotContainsString("\033[", $process->getOutput());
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

    #[TestWith(['red'])]
    #[TestWith(['yellow'])]
    public function testIgnoreMetricsOnExit(string $color): void
    {
        $process = $this->runProcess([
            '--config-file=' . self::CONFIG_FILE,
            sprintf('--ignore-%s-metrics-on-exit', $color),
            $this->getDataFileAbsolutePath(sprintf('summary-%s.xml', $color))
        ]);

        self::assertSame(0, $process->getExitCode());
        self::assertStringContainsString('Exit code: 0', $process->getOutput());
        self::assertStringContainsString("\033[", $process->getOutput());
        self::assertEmpty($process->getErrorOutput());
    }

    public function testInitAndRenderUsingDefaultConfig(): void
    {
        $directory = sys_get_temp_dir() . '/pdepend-output-' . bin2hex(random_bytes(6));
        mkdir($directory, 0700);
        $config = $directory . '/pdepend-summary-formatter.yml.dist';
        $output = $directory . '/summary.txt';

        try {
            $init = $this->runProcess(['--init'], $directory);
            self::assertSame(0, $init->getExitCode());
            self::assertFileEquals(self::CONFIG_FILE, $config);
            self::assertStringContainsString(
                'Creating default config file "pdepend-summary-formatter.yml.dist" in current working directory...' .
                PHP_EOL . 'Default config file created successfully.',
                $init->getOutput()
            );

            $process = $this->runProcess([
                '--output-file=summary.txt',
                $this->getDataFileAbsolutePath('summary-red.xml')
            ], $directory);

            self::assertSame(2, $process->getExitCode());
            self::assertEmpty($process->getErrorOutput());
            self::assertStringContainsString(
                'Rendering results to output file "summary.txt"...',
                $process->getOutput()
            );
            self::assertStringContainsString(
                $this->getDataFileContents('success-red.txt'),
                (string) file_get_contents($output)
            );
        } finally {
            foreach ([$config, $output] as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            rmdir($directory);
        }
    }

    public function testOutputFileCannotBeADirectory(): void
    {
        $process = $this->runProcess([
            '--no-color',
            '--config-file=' . self::CONFIG_FILE,
            '--output-file=' . __DIR__,
            $this->getDataFileAbsolutePath('summary-empty.xml')
        ]);

        self::assertSame(1, $process->getExitCode());
        self::assertStringContainsString('ERROR: Can not open output file', $process->getOutput());
    }

    /**
     * @param list<string> $options
     * @param array<string, string> $stats
     */
    private function runProcess(array $options = [], ?string $directory = null, array $stats = []): Process
    {
        $coverage = CodeCoverage::instance();
        $command = [PHP_BINARY];
        if ($coverage->isActive()) {
            $command[] = '-dauto_prepend_file=' . __DIR__ . '/../coverage.php';
        } elseif (class_exists(IncludeInterceptor::class, false)) {
            // Run the CLI with the same mutant as the PHPUnit process.
            $command[] = '-dauto_prepend_file=' . Registry::get()->bootstrap();
        }

        if ([] === $stats) {
            $command[] = self::SCRIPT_FILE;
        } else {
            $command[] = '-ddisable_functions=' . ini_get('disable_functions') . ',microtime,memory_get_peak_usage';
            $command[] = $this->getDataFileAbsolutePath('stats.php');
        }

        $process = new Process([...$command, ...$options], $directory, $stats, timeout: 10);
        if (!$coverage->isActive()) {
            $process->run();

            return $process;
        }

        $file = tempnam(sys_get_temp_dir(), 'pdepend-coverage-');
        if (false === $file) {
            throw new RuntimeException('Cannot create a temporary coverage file.');
        }

        try {
            $process->run(null, ['PDEPEND_COVERAGE_FILE' => $file]);
            $data = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
            $coverage->codeCoverage()->append(RawCodeCoverageData::fromXdebugWithPathCoverage($data));
        } finally {
            unlink($file);
        }

        return $process;
    }
}
