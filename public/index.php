<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/DatabaseConfig.php';
require_once __DIR__ . '/../src/Config/LibraryConfig.php';
require_once __DIR__ . '/../src/Entity/Book.php';
require_once __DIR__ . '/../src/Repository/BookRepository.php';

use App\Config\DatabaseConfig;
use App\Entity\Book;
use App\Repository\BookRepository;

$database = new DatabaseConfig();

$connection = $database->connect();

$bookRepository = new BookRepository($connection);

if (isset($_POST['add'])) {

    $book = new Book(
        $_POST['title'],
        $_POST['author'],
        (int) $_POST['year'],
        $_POST['genre']
    );

    $bookRepository->addBook($book);

    echo '<p>Book added successfully!</p>';
}

$sql = 'SELECT * FROM books';

$result = $connection->query($sql);

$books = [];

while ($row = $result->fetch_assoc()) {
    $books[] = $row;
}

include __DIR__ . '/../src/View/book_form.php';

include __DIR__ . '/../src/View/book_list.php';