<?php

declare(strict_types=1);

namespace App\Entity;

/**
 * Student entity class.
 *
 * @author YOUR NAME
 * @since 2026-05-07
 */
class Student
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }
}