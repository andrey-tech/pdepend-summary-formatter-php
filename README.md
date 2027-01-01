# Pdepend Summary Formatter

![Pdepend Summary Formatter logo](./assets/pdepend-summary-formatter-logo.png)

[![Latest Stable Version](https://poser.pugx.org/andrey-tech/pdepend-summary-formatter-php/v)](https://packagist.org/packages/andrey-tech/pdepend-summary-formatter-php)
[![Total Downloads](https://poser.pugx.org/andrey-tech/pdepend-summary-formatter-php/downloads)](//packagist.org/packages/andrey-tech/pdepend-summary-formatter-php)
[![PHP Version Require](https://poser.pugx.org/andrey-tech/pdepend-summary-formatter-php/require/php)](https://packagist.org/packages/andrey-tech/pdepend-summary-formatter-php)
[![License](https://poser.pugx.org/andrey-tech/pdepend-summary-formatter-php/license)](https://packagist.org/packages/andrey-tech/pdepend-summary-formatter-php)

Pdepend Summary Formatter is a tool to show software code quality metrics, measured by
[PHP Depend](https://github.com/pdepend/pdepend) (pdepend),
in console for development and in CI/CD pipeline.

## Table of contents
<!-- MarkdownTOC levels="1,2,3,4,5,6" autoanchor="true" autolink="true" -->

- [Installation](#installation)
- [Command line options](#command-line-options)
- [Software metrics](#software-metrics)
- [Configuration YAML file](#configuration-yaml-file)
- [Exit codes](#exit-codes)
- [Authors and Maintainers](#authors-and-maintainers)
- [License](#license)

<!-- /MarkdownTOC -->

<a id="installation"></a>
## Installation

Pdepend Summary Formatter tool requires **PHP >= 7.4**, 
latest version of [PHP Depend](https://github.com/pdepend/pdepend) 
and [Composer](https://getcomposer.org/).

```shell
composer require --dev pdepend/pdepend
composer require --dev andrey-tech/pdepend-summary-formatter-php
```

Generate a default config file `pdepend-summary-formatter.yml.dist` in current working directory:

```shell
./vendor/bin/pdepend-summary-formatter --init
```

Then run `PHP Depend` to scan your source PHP code in directory `src` and generate an XML report in file `summary.xml`:

```shell
./vendor/bin/pdepend --summary-xml=summary.xml --suffix=php src
```

Then run Pdepend Summary Formatter tool to show code quality metrics,
measured by PHP Depend, in console and to write results to specified text file `summary.txt`:

```shell
./vendor/bin/pdepend-summary-formatter summary.xml --output-file=summary.txt
```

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

An example command line of Pdepend Summary Formatter tool and PHP Depend tool:

```shell
./vendor/bin/pdepend --summary-xml=./var/summary.xml --suffix=php src,tests
./vendor/bin/pdepend-summary-formatter ./var/summary.xml --config-file=./pdepend-summary-formatter.yml --output-file=./var/summary.txt
```

An example of output text file `summary.txt`:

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
| __construct               | 81 | 1   | 1    | -    | 2     | 1     | 4   | 0.01 | 4  | 16  | 62   | 3   | 4  | 0.3 | 6   | 6   |
| getFgTagStats             | 82 | 1   | 1    | -    | 2     | 1     | 4   | 0.01 | 8  | 12  | 93   | 5   | 1  | 0.1 | 5   | 5   |
| colorizeClassMetric       | 79 | 1   | 1    | -    | 2     | 1     | 4   | 0.01 | 5  | 37  | 192  | 11  | 7  | 0.2 | 10  | 11  |
| colorizeMethodMetric      | 79 | 1   | 1    | -    | 2     | 1     | 4   | 0.01 | 5  | 37  | 192  | 11  | 7  | 0.2 | 10  | 11  |
| colorize                  | 57 | 4   | 5    | -    | 30    | 8     | 19  | 0.14 | 27 | 315 | 8517 | 473 | 12 | 0   | 32  | 63  |
| renderTemplate            | 59 | 3   | 3    | -    | 12    | 4     | 17  | 0.09 | 14 | 320 | 4379 | 243 | 23 | 0.1 | 25  | 69  |
| updateFgTagStats          | 70 | 2   | 2    | -    | 6     | 2     | 8   | 0.05 | 23 | 78  | 1813 | 101 | 3  | 0   | 13  | 21  |
| parseConfig               | 73 | 1   | 1    | -    | 2     | 1     | 16  | 0.03 | 7  | 96  | 660  | 37  | 14 | 0.1 | 13  | 26  |
+---------------------------+----+-----+------+------+-------+-------+-----+------+----+-----+------+-----+----+-----+-----+-----+

+---------------------+--------+--------+--------+--------+--------+-----+-----+-----+-----+-----+------+------+-------+
| PROJECT             | min mi | avg mi | max mi | std mi | med mi | noc | nom | noi | nof | nop | loc  | lloc | ncloc |
+---------------------+--------+--------+--------+--------+--------+-----+-----+-----+-----+-----+------+------+-------+
| 2026-03-29T05:30:57 | 57     | 72     | 82     | 9      | 76     | 11  | 80  | 0   | 0   | 3   | 1486 | 559  | 1353  |
+---------------------+--------+--------+--------+--------+--------+-----+-----+-----+-----+-----+------+------+-------+
```

<a id="software-metrics"></a>
## Software metrics

[PHP Depend](https://pdepend.org/) (pdepend) tool can generate a large set of [software metrics](https://pdepend.org/documentation/software-metrics/index.html)
from a given code base. These values can be used to measure the quality of a software project 
and they help to identify that parts of an application where a refactoring should be applied.

Pdepend Summary Formatter tool shows only the part of software metrics, measured by PHP Depend,
and shows them in `green`, `yellow` and `red` colors in the console,
according to boundaries for values, defined in configuration YAML file.

This table shows a list of the software metrics by Pdepend Summary Formatter tool
for entire project, classes, traits, methods. The table also shows 
the default values for "red" boundaries of software metrics,
based on [PHP Mess Detector](https://phpmd.org/) (PHPMD) tool.

| Metric | Description                                                                                                                                                                                                                      | Project | Class | Trait | Method |
|--------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|---------|-------|-------|--------|
| avg mi | Average [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                                                                   | 50      |       |       |        |
| cbo    | [Coupling Between Objects](https://phpmd.org/rules/design.html#couplingbetweenobjects)                                                                                                                                           |         | 13    | 13    |        |
| ccn    | [Cyclomatic Complexity Number](https://phpmd.org/rules/codesize.html#cyclomaticcomplexity)                                                                                                                                       |         |       |       | 10     |
| ccn2   | [Extended Cyclomatic Complexity Number](https://stackoverflow.com/questions/27954015/cyclomatic-complexity-and-variants)                                                                                                         |         |       |       | 10     |
| cogc   | [Cognitive Complexity](https://www.sonarsource.com/docs/CognitiveComplexity.pdf)                                                                                                                                                 |         |       |       | 15     |
| cis    | [Class Interface Size](https://phpmd.org/rules/codesize.html#excessivepubliccount)                                                                                                                                               |         | 45    | 45    |        |
| crap0  | [Change Risk Analysis and Predictions Index](https://www.artima.com/weblogs/viewpost.jsp?thread=210575) for 0% coverage                                                                                                          |         |       |       | 29     |
| dit    | [Depth of Inheritance Tree](https://phpmd.org/rules/design.html#depthofinheritance)                                                                                                                                              |         | 6     |       |        |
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
| loc    | [Lines Of Code](https://phpmd.org/rules/codesize.html#excessivemethodlength)                                                                                                                                                     |         | 1000  |       | 100    |
| max mi | Maximum of [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                                                                | 50      |       |       |        |
| mi     | [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                                                                           |         |       |       | 50     |
| min mi | Minimum of [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                                                                | 50      |       |       |        |
| nocc   | [Number Of Child Classes](https://phpmd.org/rules/design.html#numberofchildren)                                                                                                                                                  |         | 15    |       |        |
| ncloc  | Non Comment Lines Of Code                                                                                                                                                                                                        | ✓       |       |       |        |
| noc    | Number Of Classes                                                                                                                                                                                                                | ✓       |       |       |        |
| nof    | Number Of Functions                                                                                                                                                                                                              | ✓       |       |       |        |
| noi    | Number Of Interfaces                                                                                                                                                                                                             | ✓       |       |       |        |
| nom    | [Number Of Methods](https://phpmd.org/rules/codesize.html#toomanymethods)                                                                                                                                                        |         | 25    |       |        |
| npm    | [Number of Public Methods](https://phpmd.org/rules/codesize.html#toomanypublicmethods)                                                                                                                                           |         | 20    | 20    |        |
| npath  | [NPath Complexity](https://phpmd.org/rules/codesize.html#npathcomplexity)                                                                                                                                                        |         |       |       | 200    |
| nop    | Number of Packages (namespaces)                                                                                                                                                                                                  | ✓       |       |       |        |
| std mi | [Standard deviation](https://en.wikipedia.org/wiki/Standard_deviation) of [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022) | ✓       |       |       |        |
| med mi | [Median](https://en.wikipedia.org/wiki/Median) of [Maintainability Index](https://learn.microsoft.com/en-us/visualstudio/code-quality/code-metrics-maintainability-index-range-and-meaning?view=vs-2022)                         | ✓       |       |       |        |
| vars   | [Number of Properties](https://phpmd.org/rules/codesize.html#toomanyfields)                                                                                                                                                      |         | 15    | 15    |        |
| wmc    | [Weighted Method Count](https://phpmd.org/rules/codesize.html#excessiveclasscomplexity)                                                                                                                                          |         | 50    | 50    |        |

Note: ✓ — means there are no defined "red" color boundaries for this metric.

The optional [andrey-tech/pdepend-cognitive-complexity-php](https://github.com/andrey-tech/pdepend-cognitive-complexity-php)
extension adds `cogc` to `summary.xml`.
The formatter displays a dash (`-`) when a method has no `cogc` attribute and `0` when its score is zero.
If you already have a configuration file, copy the `cogc` block from the
[default configuration](config/pdepend-summary-formatter.yml.dist) into `colorizer.metrics.method`.

<a id="configuration-yaml-file"></a>
## Configuration YAML file

By default Pdepend Summary Formatter tool is looking for following configuration YAML files is current working directory:
- `pdepend-summary-formatter.yml`,
- `pdepend-summary-formatter.yml.dist`.

Configuration YAML file allows to set color boundaries for values of software metrics.

Pdepend Summary Formatter tool currently defines three color boundaries:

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

<a id="authors-and-maintainers"></a>
## Authors and Maintainers

The author and maintainer of Pdepend Summary Formatter tool is [andrey-tech](https://github.com/andrey-tech).

<a id="license"></a>
## License

This tool is licensed under the [MIT license](./LICENSE).
