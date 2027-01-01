# PDepend Summary Formatter

![PDepend Summary Formatter logo](./assets/pdepend-summary-formatter-logo.png)

[![Latest stable version](https://img.shields.io/packagist/v/andrey-tech/pdepend-summary-formatter-php.svg)](https://packagist.org/packages/andrey-tech/pdepend-summary-formatter-php)
[![Total downloads](https://img.shields.io/packagist/dt/andrey-tech/pdepend-summary-formatter-php.svg)](https://packagist.org/packages/andrey-tech/pdepend-summary-formatter-php)
[![PHP ^8.1](https://img.shields.io/badge/PHP-%5E8.1-777BB4.svg)](composer.json)
[![PDepend ^3.1](https://img.shields.io/badge/PDepend-%5E3.1-5555AA.svg)](composer.json)
[![MIT license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

[![Tests](https://github.com/andrey-tech/pdepend-summary-formatter-php/actions/workflows/php.yml/badge.svg)](https://github.com/andrey-tech/pdepend-summary-formatter-php/actions/workflows/php.yml)
[![Line coverage](https://img.shields.io/endpoint?url=https://raw.githubusercontent.com/andrey-tech/pdepend-summary-formatter-php/badges/coverage.json)](https://github.com/andrey-tech/pdepend-summary-formatter-php/actions/workflows/php.yml)
[![Mutation score indicator (MSI)](https://img.shields.io/endpoint?url=https://raw.githubusercontent.com/andrey-tech/pdepend-summary-formatter-php/badges/msi.json)](https://github.com/andrey-tech/pdepend-summary-formatter-php/actions/workflows/php.yml)
[![Psalm level 1](https://img.shields.io/badge/Psalm-level%201-brightgreen.svg)](https://github.com/andrey-tech/pdepend-summary-formatter-php/blob/HEAD/psalm.xml.dist)

PDepend Summary Formatter is a tool to show software code quality metrics, measured by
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
- [Mutation testing](#mutation-testing)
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

The PDepend Summary Formatter tool command line interface also accepts the following optional arguments:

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
FILE: /app/src/Service/Order.php
+---------------------------+-----+-----+-----+-----+-----+-----+------+-----+------+
| CLASS                     | wmc | cbo | loc | cis | nom | npm | vars | dit | nocc |
+---------------------------+-----+-----+-----+-----+-----+-----+------+-----+------+
| Order                     | 52  | 5   | 362 | 6   | 8   | 6   | 4    | 0   | 0    |
+---------------------------+-----+-----+-----+-----+-----+-----+------+-----+------+
+---------------------------+----+-----+------+------+-------+-------+-----+------+----+------+-------+------+----+-----+-----+-----+
| METHOD                    | mi | ccn | ccn2 | cogc | crap0 | npath | loc | hb   | hd | hv   | he    | ht   | hi | hl  | hnd | hnt |
+---------------------------+----+-----+------+------+-------+-------+-----+------+----+------+-------+------+----+-----+-----+-----+
| __construct               | 85 | 1   | 1    | 0    | 2     | 1     | 5   | 0.01 | 3  | 52   | 173   | 10   | 16 | 0.3 | 11  | 15  |
| findById                  | 78 | 2   | 2    | 1    | 6     | 2     | 9   | 0.03 | 6  | 116  | 722   | 40   | 19 | 0.2 | 16  | 29  |
| addItem                   | 68 | 4   | 5    | 6    | 30    | 8     | 23  | 0.1  | 16 | 323  | 5173  | 287  | 20 | 0.1 | 27  | 68  |
| applyDiscount             | 56 | 8   | 9    | 12   | 90    | 72    | 42  | 0.22 | 26 | 641  | 16843 | 936  | 24 | 0   | 37  | 123 |
| calculateTotal            | 65 | 4   | 4    | 5    | 20    | 6     | 18  | 0.06 | 9  | 245  | 2300  | 128  | 26 | 0.1 | 28  | 51  |
| validateOrder             | 48 | 10  | 12   | 16   | 156   | 256   | 64  | 0.3  | 30 | 901  | 27387 | 1521 | 30 | 0   | 43  | 166 |
| calculateShipping         | 53 | 9   | 10   | 15   | 110   | 120   | 51  | 0.2  | 23 | 641  | 14431 | 802  | 28 | 0   | 37  | 123 |
| placeOrder                | 38 | 14  | 17   | 24   | 306   | 576   | 112 | 0.62 | 50 | 1611 | 80234 | 4457 | 32 | 0   | 58  | 275 |
+---------------------------+----+-----+------+------+-------+-------+-----+------+----+------+-------+------+----+-----+-----+-----+

+---------------------+--------+--------+--------+--------+--------+-----+-----+-----+-----+-----+-----+------+-------+
| PROJECT             | min mi | avg mi | max mi | std mi | med mi | noc | nom | noi | nof | nop | loc | lloc | ncloc |
+---------------------+--------+--------+--------+--------+--------+-----+-----+-----+-----+-----+-----+------+-------+
| 2026-03-29T11:20:16 | 38     | 61     | 85     | 15     | 61     | 1   | 8   | 0   | 0   | 1   | 372 | 155  | 336   |
+---------------------+--------+--------+--------+--------+--------+-----+-----+-----+-----+-----+-----+------+-------+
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

PDepend Summary Formatter tool currently defines four different exit codes:

| Code | Description                                                                                                                       |
|------|-----------------------------------------------------------------------------------------------------------------------------------|
| 0    | This exit code indicates that everything worked as expected without "red" or "yellow" metrics.                                    |
| 1    | This exit code indicates that an error/exception occurred which has interrupted tool during execution.                            |
| 2    | This exit code means that tool has processed the summary file without the occurrence of an error/exception with "red" metrics.    |
| 3    | This exit code means that tool has processed the summary file without the occurrence of an error/exception with "yellow" metrics. |

<a id="authors-and-maintainers"></a>
## Authors and Maintainers

The author and maintainer of PDepend Summary Formatter tool is [andrey-tech](https://github.com/andrey-tech).

<a id="license"></a>
## License

This tool is licensed under the [MIT license](./LICENSE).
