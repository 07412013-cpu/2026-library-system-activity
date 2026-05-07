<h2>Library Report</h2>

<p>
    Total Books:
    <?= $totalBooks ?? 0; ?>
</p>

<p>
    Borrowed Books:
    <?= $totalBorrowed ?? 0; ?>
</p>

<p>
    Returned Books:
    <?= $totalReturned ?? 0; ?>
</p>

<p>
    Total Fines:
    ₱<?= $totalFines ?? 0; ?>
</p>

</body>
</html>