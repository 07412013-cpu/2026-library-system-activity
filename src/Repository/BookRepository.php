<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Book;
use mysqli;

class BookRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function addBook(Book $book): void
    {
        $sql = 'INSERT INTO books(title, author, year, genre)
                VALUES (?, ?, ?, ?)';

        $statement = $this->connection->prepare($sql);

        $title = $book->getTitle();
        $author = $book->getAuthor();
        $year = $book->getYear();
        $genre = $book->getGenre();

        $statement->bind_param(
            'ssis',
            $title,
            $author,
            $year,
            $genre
        );

        $statement->execute();
    }
}