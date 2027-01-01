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
use PHPUnit\Runner\CodeCoverage;
use RuntimeException;
use SebastianBergmann\CodeCoverage\Data\RawCodeCoverageData;
use Symfony\Component\Process\Process;

use function bin2hex;
use function file_get_contents;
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

            $process = $this->runProcess([
                '--output-file=summary.txt',
                $this->getDataFileAbsolutePath('summary-red.xml')
            ], $directory);

            self::assertSame(2, $process->getExitCode());
            self::assertEmpty($process->getErrorOutput());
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
     */
    private function runProcess(array $options = [], ?string $directory = null): Process
    {
        $coverage = CodeCoverage::instance();
        if (!$coverage->isActive()) {
            $process = new Process([PHP_BINARY, self::SCRIPT_FILE, ...$options], $directory, timeout: 10);
            $process->run();

            return $process;
        }

        $process = new Process([
            PHP_BINARY,
            '-d',
            'auto_prepend_file=' . __DIR__ . '/../coverage.php',
            self::SCRIPT_FILE,
            ...$options
        ], $directory, timeout: 10);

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
