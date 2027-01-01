# PDepend Summary Formatter

![PDepend Summary Formatter logo](./assets/pdepend-summary-formatter-logo.png)

[![Latest stable version](https://img.shields.io/packagist/v/andrey-tech/pdepend-summary-formatter-php.svg)](https://packagist.org/packages/andrey-tech/pdepend-summary-formatter-php)
[![Total downloads](https://img.shields.io/packagist/dt/andrey-tech/pdepend-summary-formatter-php.svg)](https://packagist.org/packages/andrey-tech/pdepend-summary-formatter-php)
[![PHP ^8.1](https://img.shields.io/badge/PHP-%5E8.1-777BB4.svg)](composer.json)
[![PDepend ^3.1](https://img.shields.io/badge/PDepend-%5E3.1-5555AA.svg)](composer.json)
[![MIT license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

[![Tests](https://github.com/andrey-tech/pdepend-summary-formatter-php/actions/workflows/php.yml/badge.svg)](https://github.com/andrey-tech/pdepend-summary-formatter-php/actions/workflows/php.yml)
[![Line coverage](https://img.shields.io/endpoint?url=https://raw.githubusercontent.com/andrey-tech/pdepend-summary-formatter-php/badges/coverage.json)](https://github.com/andrey-tech/pdepend-summary-formatter-php/actions/workflows/php.yml)
[![Psalm level 1](https://img.shields.io/badge/Psalm-level%201-brightgreen.svg)](https://github.com/andrey-tech/pdepend-summary-formatter-php/blob/HEAD/psalm.xml.dist)

Pdepend Summary Formatter is a tool to show software code quality metrics, measured by
[PHP Depend (PDepend)](https://github.com/pdepend/pdepend),
in console for development and in CI/CD pipeline.

## Table of contents
- [Installation](#installation)
  - [Cognitive Complexity (optional)](#cognitive-complexity-optional)
- [Command line options](#command-line-options)
- [Software metrics](#software-metrics)
- [Configuration YAML file](#configuration-yaml-file)
- [Exit codes](#exit-codes)
- [Test coverage](#test-coverage)
- [Authors and Maintainers](#authors-and-maintainers)
- [License](#license)

<a id="installation"></a>
## Installation

```shell
composer require --dev pdepend/pdepend
composer require --dev andrey-tech/pdepend-summary-formatter-php
```

Generate the default configuration file `pdepend-summary-formatter.yml.dist` in the current directory.

```shell
./vendor/bin/pdepend-summary-formatter --init
```

To include Cognitive Complexity, [enable the extension](#cognitive-complexity-optional) before generating the report.

Scan the PHP files in `src`, display the results in the console and save a copy to `summary.txt`.

```shell
./vendor/bin/pdepend --summary-xml=summary.xml --suffix=php src
./vendor/bin/pdepend-summary-formatter summary.xml --output-file=summary.txt
```

<a id="cognitive-complexity-optional"></a>
### Cognitive Complexity (optional)

[Install and enable the extension](https://github.com/andrey-tech/pdepend-cognitive-complexity-php#installation)
to add `cogc` to `summary.xml`. The method table shows `-` when the score is missing.

<a id="command-line-options"></a>
## Command line options

```shell
./vendor/bin/pdepend-summary-formatter <path to pdepend file summary.xml>
```

The Pdepend Summary Formatter tool command line interface also accepts the following optional arguments:

- `--init` — Will generate a default config file `pdepend-summary-formatter.yml.dist` in current working directory.
- `--output-file=` — Write results also to the specified text file.
- `--config-file=` — The filepath to a custom config YAML file.
- `--ignore-red-metrics-on-exit` — Will exit with a zero code, even "red" metrics exist.
- `--ignore-yellow-metrics-on-exit` — Will exit with a zero code, even "yellow" metrics exist.
- `--no-color` — Disable colors in console.

This example scans `src` and `tests` and saves the XML and text reports in `var`.

```shell
mkdir -p var
./vendor/bin/pdepend --summary-xml=./var/summary.xml --suffix=php src,tests
./vendor/bin/pdepend-summary-formatter ./var/summary.xml --output-file=./var/summary.txt
```

The resulting `summary.txt` looks like this.

```text
FILE: /app/src/AndreyTech/Pdepend/Summary/Formatter/Colorizer.php
+---------------------------+-----+-----+-----+-----+-----+-----+------+-----+------+
| CLASS                     | wmc | cbo | loc | cis | nom | npm | vars | dit | nocc |
+---------------------------+-----+-----+-----+-----+-----+-----+------+-----+------+
| Colorizer                 | 15  | 0   | 117 | 4   | 8   | 4   | 3    | 0   | 0    |
+---------------------------+-----+-----+-----+-----+-----+-----+------+-----+------+
+---------------------------+----+-----+------+------+-------+-------+-----+------+----+-----+------+-----+----+-----+-----+-----+
| METHOD                    | mi | ccn | ccn2 | cogc | crap0 | npath | loc | hb   | hd | hv  | he   | ht  | hi | hl  | hnd | hnt |
+---------------------------+----+-----+------+------+-------+-------+-----+------+----+-----+------+-----+----+-----+-----+-----+
| __construct               | 81 | 1   | 1    | 0    | 2     | 1     | 4   | 0.01 | 4  | 16  | 62   | 3   | 4  | 0.3 | 6   | 6   |
| getFgTagStats             | 82 | 1   | 1    | 0    | 2     | 1     | 4   | 0.01 | 8  | 12  | 93   | 5   | 1  | 0.1 | 5   | 5   |
| colorizeClassMetric       | 79 | 1   | 1    | 0    | 2     | 1     | 4   | 0.01 | 5  | 37  | 192  | 11  | 7  | 0.2 | 10  | 11  |
| colorizeMethodMetric      | 79 | 1   | 1    | 0    | 2     | 1     | 4   | 0.01 | 5  | 37  | 192  | 11  | 7  | 0.2 | 10  | 11  |
| colorize                  | 57 | 4   | 5    | 5    | 30    | 8     | 19  | 0.14 | 27 | 315 | 8517 | 473 | 12 | 0   | 32  | 63  |
| renderTemplate            | 59 | 3   | 3    | 2    | 12    | 4     | 17  | 0.09 | 14 | 320 | 4379 | 243 | 23 | 0.1 | 25  | 69  |
| updateFgTagStats          | 70 | 2   | 2    | 1    | 6     | 2     | 8   | 0.05 | 23 | 78  | 1813 | 101 | 3  | 0   | 13  | 21  |
| parseConfig               | 73 | 1   | 1    | 0    | 2     | 1     | 16  | 0.03 | 7  | 96  | 660  | 37  | 14 | 0.1 | 13  | 26  |
+---------------------------+----+-----+------+------+-------+-------+-----+------+----+-----+------+-----+----+-----+-----+-----+

+---------------------+--------+--------+--------+--------+--------+-----+-----+-----+-----+-----+------+------+-------+
| PROJECT             | min mi | avg mi | max mi | std mi | med mi | noc | nom | noi | nof | nop | loc  | lloc | ncloc |
+---------------------+--------+--------+--------+--------+--------+-----+-----+-----+-----+-----+------+------+-------+
| 2026-03-29T05:30:57 | 57     | 72     | 82     | 9      | 76     | 11  | 80  | 0   | 0   | 3   | 1486 | 559  | 1353  |
+---------------------+--------+--------+--------+--------+--------+-----+-----+-----+-----+-----+------+------+-------+
```

<a id="software-metrics"></a>
## Software metrics

The formatter displays a subset of [PHP Depend metrics](https://pdepend.org/documentation/software-metrics/index.html).
The table shows which values appear in red with the [default configuration](config/pdepend-summary-formatter.yml.dist).
A check mark (✓) means the metric is displayed without a red threshold. A blank cell means the metric is omitted.

The formatter rounds Maintainability Index (MI) values before applying the color ranges.
For `cogc`, scores of 0–11 are green, 12–15 are yellow and 16 or higher are red.
For `crap0`, values of 30 or higher are yellow.

| Metric | Description                                                                                                                                                                                                                      | Project | Class | Trait | Method |
|--------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|---------|-------|-------|--------|
| avg mi | Average [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                                                                   | 0–49    |       |       |        |
| cbo    | [Coupling Between Objects](https://phpmd.org/rules/design.html#couplingbetweenobjects)                                                                                                                                           |         | ≥14   | ≥14   |        |
| ccn    | [Cyclomatic Complexity Number](https://phpmd.org/rules/codesize.html#cyclomaticcomplexity)                                                                                                                                       |         |       |       | ≥11    |
| ccn2   | [Extended Cyclomatic Complexity Number](https://stackoverflow.com/questions/27954015/cyclomatic-complexity-and-variants)                                                                                                         |         |       |       | ≥11    |
| cogc   | [Cognitive Complexity](https://www.sonarsource.com/docs/CognitiveComplexity.pdf)                                                                                                                                                 |         |       |       | ≥16    |
| cis    | [Class Interface Size](https://phpmd.org/rules/codesize.html#excessivepubliccount)                                                                                                                                               |         | ≥46   | ≥46   |        |
| crap0  | [Change Risk Analysis and Predictions Index](https://www.artima.com/weblogs/viewpost.jsp?thread=210575) for 0% coverage                                                                                                          |         |       |       | ✓      |
| dit    | [Depth of Inheritance Tree](https://phpmd.org/rules/design.html#depthofinheritance)                                                                                                                                              |         | ≥7    |       |        |
| hb     | [Halstead Bugs](https://en.wikipedia.org/wiki/Halstead_complexity_measures)                                                                                                                                                      |         |       |       | ✓      |
| hd     | [Halstead Difficulty](https://en.wikipedia.org/wiki/Halstead_complexity_measures)                                                                                                                                                |         |       |       | ✓      |
| he     | [Halstead Effort](https://en.wikipedia.org/wiki/Halstead_complexity_measures)                                                                                                                                                    |         |       |       | ✓      |
| hi     | [Halstead Intelligence Content](https://en.wikipedia.org/wiki/Halstead_complexity_measures)                                                                                                                                      |         |       |       | ✓      |
| hl     | [Halstead Level](https://en.wikipedia.org/wiki/Halstead_complexity_measures)                                                                                                                                                     |         |       |       | ✓      |
| hnd    | [Halstead Vocabulary](https://en.wikipedia.org/wiki/Halstead_complexity_measures)                                                                                                                                                |         |       |       | ✓      |
| hnt    | [Halstead Length](https://en.wikipedia.org/wiki/Halstead_complexity_measures)                                                                                                                                                    |         |       |       | ✓      |
| ht     | [Halstead Programming Time](https://en.wikipedia.org/wiki/Halstead_complexity_measures)                                                                                                                                          |         |       |       | ✓      |
| hv     | [Halstead Volume](https://en.wikipedia.org/wiki/Halstead_complexity_measures)                                                                                                                                                    |         |       |       | ✓      |
| lloc   | Logical Lines Of Code                                                                                                                                                                                                            | ✓       |       |       |        |
| loc    | [Lines Of Code](https://phpmd.org/rules/codesize.html#excessivemethodlength)                                                                                                                                                     | ✓       | ≥1001 |       | ≥101   |
| max mi | Maximum of [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                                                                | 0–49    |       |       |        |
| mi     | [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                                                                           |         |       |       | 0–49   |
| min mi | Minimum of [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                                                                | 0–49    |       |       |        |
| nocc   | [Number Of Child Classes](https://phpmd.org/rules/design.html#numberofchildren)                                                                                                                                                  |         | ≥16   |       |        |
| ncloc  | Non Comment Lines Of Code                                                                                                                                                                                                        | ✓       |       |       |        |
| noc    | Number Of Classes                                                                                                                                                                                                                | ✓       |       |       |        |
| nof    | Number Of Functions                                                                                                                                                                                                              | ✓       |       |       |        |
| noi    | Number Of Interfaces                                                                                                                                                                                                             | ✓       |       |       |        |
| nom    | [Number Of Methods](https://phpmd.org/rules/codesize.html#toomanymethods)                                                                                                                                                        | ✓       | ≥26   |       |        |
| npm    | [Number of Public Methods](https://phpmd.org/rules/codesize.html#toomanypublicmethods)                                                                                                                                           |         | ≥21   | ≥21   |        |
| npath  | [NPath Complexity](https://phpmd.org/rules/codesize.html#npathcomplexity)                                                                                                                                                        |         |       |       | ≥201   |
| nop    | Number of Packages (namespaces)                                                                                                                                                                                                  | ✓       |       |       |        |
| std mi | [Standard deviation](https://en.wikipedia.org/wiki/Standard_deviation) of [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022) | ✓       |       |       |        |
| med mi | [Median](https://en.wikipedia.org/wiki/Median) of [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                         | 0–49    |       |       |        |
| vars   | [Number of Properties](https://phpmd.org/rules/codesize.html#toomanyfields)                                                                                                                                                      |         | ≥16   | ≥16   |        |
| wmc    | [Weighted Method Count](https://phpmd.org/rules/codesize.html#excessiveclasscomplexity)                                                                                                                                          |         | ≥51   | ≥51   |        |

<a id="configuration-yaml-file"></a>
## Configuration YAML file

The formatter looks for `pdepend-summary-formatter.yml` in the current directory first,
then falls back to `pdepend-summary-formatter.yml.dist`. Use `--config-file` to select a different file.

The default configuration uses three colors. Red takes precedence over yellow when determining the exit code.

| Color    | Description | Exit code |
|----------|-------------|-----------|
| `green`  | Ok          | 0         |
| `yellow` | Warning     | 3         |
| `red`    | Error       | 2         |

A white value means there are no defined color boundaries for this metric.

> You can also add/set custom colors and styles.
> See [How to Color and Style the Console Output](https://symfony.com/doc/current/console/coloring.html) in Symfony console.

Fragment of default configuration file:  
```yaml
colorizer:
  metrics:

    # Metrics of class
    class:

      # https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-class-coupling?view=vs-2022
      # https://phpmd.org/rules/design.html#couplingbetweenobjects
      # https://pdepend.org/documentation/software-metrics/coupling-between-objects.html
      cbo:
        green: [ 0, 13 ]
        red+bold: [ 14, null ]

    # Metrics of method
    method:

      # https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-cyclomatic-complexity?view=vs-2022
      # https://phpmd.org/rules/codesize.html#cyclomaticcomplexity
      ccn:
        green: [ 1, 7 ]
        yellow+bold: [ 8, 10 ]
        red+bold: [ 11, null ]

      # Cognitive Complexity
      # https://www.sonarsource.com/docs/CognitiveComplexity.pdf
      # https://rules.sonarsource.com/php/RSPEC-3776/
      cogc:
        green: [ 0, 11 ]
        yellow+bold: [ 12, 15 ]
        red+bold: [ 16, null ]
```

<a id="exit-codes"></a>
## Exit codes

Pdepend Summary Formatter tool currently defines four different exit codes:

| Code | Description                                                                                                                       |
|------|-----------------------------------------------------------------------------------------------------------------------------------|
| 0    | This exit code indicates that everything worked as expected without "red" or "yellow" metrics.                                    |
| 1    | This exit code indicates that an error/exception occurred which has interrupted tool during execution.                            |
| 2    | This exit code means that tool has processed the summary file without the occurrence of an error/exception with "red" metrics.    |
| 3    | This exit code means that tool has processed the summary file without the occurrence of an error/exception with "yellow" metrics. |

<a id="test-coverage"></a>
## Test coverage

Run `composer coverage` with Xdebug installed. Use a non-root Linux user to run all filesystem permission tests.

Open `var/tests/coverage/index.html` for line, branch and path coverage. The Cobertura report is in
`var/tests/coverage.xml`. GitHub Actions requires 100% line and branch coverage on PHP 8.5.

<a id="authors-and-maintainers"></a>
## Authors and Maintainers

The author and maintainer of Pdepend Summary Formatter tool is [andrey-tech](https://github.com/andrey-tech).

<a id="license"></a>
## License

This tool is licensed under the [MIT license](./LICENSE).
