<?php

declare(strict_types=1);

namespace App\Service;

use App\Config\LibraryConfig;

/**
 * Library business logic.
 *
 * @author YOUR NAME
 * @since 2026-05-07
 */
class LibraryService
{
    public function calculateFine(int $daysLate): float
    {
        if ($daysLate <= 0) {
            return 0;
        }

        return $daysLate * LibraryConfig::DAILY_FINE_RATE;
    }
}