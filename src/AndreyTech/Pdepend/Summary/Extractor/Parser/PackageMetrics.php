<?php

/*
 * SPDX-FileCopyrightText: Copyright (c) 2023-2027 andrey-tech <https://github.com/andrey-tech/>
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace AndreyTech\Pdepend\Summary\Extractor\Parser;

final class PackageMetrics
{
    public string $name;

    /**
     * @var TraitMetrics[]
     */
    public array $traits = [];

    /**
     * @var ClassMetrics[]
     */
    public array $classes = [];

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function addTraitMetrics(TraitMetrics $traitMetrics): void
    {
        $this->traits[] = $traitMetrics;
    }

    public function addClassMetrics(ClassMetrics $classMetrics): void
    {
        $this->classes[] = $classMetrics;
    }
}
