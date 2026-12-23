<?php
require 'connect.php';

// Fetch all books from database
$stmt = $pdo->query("SELECT * FROM exam_books");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
    <head>
        <title>Exam Books</title>
    </head>

    <body>
        <h1>Exam Books</h1>

        <?php if (count($books) > 0): ?>
            <div class="book-grid">
                <?php foreach ($books as $book): ?>
                    <div class="card">
                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                        <p><strong>Pages:</strong> <?php echo htmlspecialchars($book['pages']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No books found in the database.</p>
        <?php endif; ?>
    </body>

</html>
