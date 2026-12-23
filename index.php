<?php
require 'connect.php';
?>

<html>
    <head>
        <title>Mock_Exam</title>
    </head>

    <body>
        <?php
        $success = $_GET['success'] ?? false;
        $error = $_GET['error'] ?? '';
        ?>
        <?php if ($success): ?>
            <div class="alert success">Book added successfully!</div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert error">Error: <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <h1>Mock_Exam</h1>

        <form method="POST" action="insert.php">

            <div class="form_input">
                <label>title :</label>
                <input type="text" name="title" id="input" required placeholder="Book title">
            </div>

            <div class="form_input">
                <label>pages :</label>
                <input type="number" name="pages" id="input" required placeholder="Number of pages">
            </div>

            <div class="button">
                <button type="submit">Add book</button>
            </div>

        </form>
    </body>

</html>
