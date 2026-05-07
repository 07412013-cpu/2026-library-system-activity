<?php

declare(strict_types=1);

namespace App\Config;

use mysqli;

class DatabaseConfig
{
    public function connect(): mysqli
    {
        return new mysqli(
            'localhost',
            'root',
            '',
            'library_db'
        );
    }
}