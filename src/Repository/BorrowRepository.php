<?php

declare(strict_types=1);

namespace App\Repository;

use mysqli;

/**
 * Handles borrow transactions.
 *
 * @author YOUR NAME
 * @since 2026-05-07
 */
class BorrowRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function borrowBook(
        int $studentId,
        int $bookId
    ): bool {
        $sql = 'INSERT INTO borrow_records(student_id, book_id)
                VALUES (?, ?)';

        $statement = $this->connection->prepare($sql);

        $statement->bind_param(
            'ii',
            $studentId,
            $bookId
        );

        return $statement->execute();
    }
}