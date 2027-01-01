<?php

/*
 * SPDX-FileCopyrightText: Copyright (c) 2023-2027 andrey-tech <https://github.com/andrey-tech/>
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Test\Functional;

use AndreyTech\Pdepend\Summary\Formatter\Config;
use Infection\StreamWrapper\IncludeInterceptor;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Symfony\Component\Console\Output\ConsoleOutput;

use function bin2hex;
use function chdir;
use function chmod;
use function class_exists;
use function file_put_contents;
use function getcwd;
use function is_dir;
use function is_file;
use function is_readable;
use function is_writable;
use function mkdir;
use function preg_quote;
use function random_bytes;
use function rmdir;
use function sys_get_temp_dir;
use function touch;
use function unlink;

final class ConfigTest extends TestCase
{
    private const SUMMARY = 'summary.xml';
    private const CONFIG = 'pdepend-summary-formatter.yml';
    private const DIST = self::CONFIG . '.dist';

    private string $cwd;
    private string $directory;

    protected function setUp(): void
    {
        $this->cwd = getcwd();
        $directory = sys_get_temp_dir() . '/pdepend-config-' . bin2hex(random_bytes(6));
        if (!mkdir($directory, 0700) || !chdir($directory)) {
            self::fail('Cannot enter the temporary test directory.');
        }

        $this->directory = $directory;
    }

    protected function tearDown(): void
    {
        chdir($this->cwd);
        if (!isset($this->directory) || !is_dir($this->directory)) {
            return;
        }

        chmod($this->directory, 0700);
        foreach ([ self::SUMMARY, self::CONFIG, self::DIST ] as $name) {
            $path = $this->directory . '/' . $name;
            if (is_dir($path)) {
                rmdir($path);
            } elseif (is_file($path)) {
                unlink($path);
            }
        }

        rmdir($this->directory);
    }

    #[TestWith([[], 'Missing required argument'])]
    #[TestWith([[''], 'Missing required argument'])]
    #[TestWith([[self::SUMMARY], 'Can not find summary file "summary.xml".'])]
    public function testMissingSummaryFile(array $arguments, string $message): void
    {
        $config = $this->config(...$arguments);
        $this->expectConfigError($message);
        $config->handleArgumentSummaryFile();
    }

    public function testEmptyConfigOption(): void
    {
        $config = $this->config('--config-file=');
        $this->expectConfigError('The "--config-file" option requires a value.');
        $config->handleOptionConfigFile();
    }

    public function testEmptyOutputOption(): void
    {
        $config = $this->config('--output-file=');
        $this->expectConfigError('The "--output-file" option requires a value.');
        $config->handleOptionOutputFile();
    }

    public function testMissingConfigFile(): void
    {
        $this->expectConfigError(
            'Can not find config file in current working directory. ' .
            'Please, use option --init or --config-file=<path to config file>.'
        );
        $this->config()->handleOptionConfigFile();
    }

    public function testEmptyConfigHasNoRules(): void
    {
        touch(self::CONFIG);
        $config = $this->config();
        $config->parseConfigFile(self::CONFIG);
        self::assertSame([], $config->getConfiguration());
    }

    #[TestWith([self::SUMMARY, 'Can not read summary file'])]
    #[TestWith([self::CONFIG, 'Can not read config file'])]
    public function testUnreadableFile(string $file, string $message): void
    {
        touch($file);
        chmod($file, 0000);
        if (is_readable($file)) {
            self::markTestSkipped('The current user can read files without read permissions.');
        }

        $config = $this->config($file);
        // Load the mutant first. Infection's file wrapper hides unreadable files from is_file().
        $intercepted = class_exists(IncludeInterceptor::class, false);
        if ($intercepted) {
            IncludeInterceptor::disable();
        }

        try {
            $this->expectConfigError($message);
            if (self::SUMMARY === $file) {
                $config->handleArgumentSummaryFile();
            } else {
                $config->handleOptionConfigFile();
            }
        } finally {
            chmod($file, 0600);
            if ($intercepted) {
                IncludeInterceptor::enable();
            }
        }
    }

    public function testInitReplacesExistingDefaultConfig(): void
    {
        file_put_contents(self::DIST, 'old');
        self::assertTrue($this->config('--init')->handleOptionInit());
        self::assertFileEquals(__DIR__ . '/../../config/' . self::DIST, self::DIST);
    }

    public function testInitRejectsDirectoryAsTarget(): void
    {
        mkdir(self::DIST);
        $this->expectConfigError('Can not create default config file');
        $this->config('--init')->handleOptionInit();
    }

    #[TestWith(['.', 'Can not write to current working directory'])]
    #[TestWith([self::DIST, 'Can not create default config file'])]
    public function testInitRejectsReadOnlyTarget(string $target, string $message): void
    {
        if (self::DIST === $target) {
            touch($target);
        }

        chmod($target, 0500);
        if (is_writable($target)) {
            self::markTestSkipped('The current user can write without write permissions.');
        }

        $this->expectConfigError($message);
        $this->config('--init')->handleOptionInit();
    }

    #[TestWith([true])]
    #[TestWith([false])]
    public function testUnavailableWorkingDirectory(bool $init): void
    {
        if ('Linux' !== PHP_OS_FAMILY) {
            self::markTestSkipped('Requires a removable working directory.');
        }

        $config = $init ? $this->config('--init') : $this->config();
        self::assertTrue(rmdir($this->directory));
        $this->expectConfigError('current working directory');
        if ($init) {
            $config->handleOptionInit();
        } else {
            $config->handleOptionConfigFile();
        }
    }

    private function expectConfigError(string $message): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageMatches('/' . preg_quote($message, '/') . '/');
    }

    private function config(string ...$arguments): Config
    {
        $argv = $_SERVER['argv'];
        try {
            $_SERVER['argv'] = [ 'pdepend-summary-formatter', ...$arguments ];
            $config = new Config(new ConsoleOutput(ConsoleOutput::VERBOSITY_QUIET));
            $config->buildArgvInput();

            return $config;
        } finally {
            $_SERVER['argv'] = $argv;
        }
    }
}
