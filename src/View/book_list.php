<h2>Book List</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Year</th>
        <th>Genre</th>
    </tr>

    <?php foreach ($books as $book): ?>

        <tr>

            <td>
                <?= $book['book_id']; ?>
            </td>

            <td>
                <?= $book['title']; ?>
            </td>

            <td>
                <?= $book['author']; ?>
            </td>

            <td>
                <?= $book['year']; ?>
            </td>

            <td>
                <?= $book['genre']; ?>
            </td>

        </tr>

    <?php endforeach; ?>

</table>

<br>