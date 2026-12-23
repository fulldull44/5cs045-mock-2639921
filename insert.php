<?php
require 'connect.php';

$title = $_POST['title'] ?? '';
$pages = $_POST['pages'] ?? '';

if (empty($title) || empty($pages)) {
    header('Location: index.php?error=invalid_input');
    exit;
}

$stmt = $pdo->prepare("INSERT INTO exam_books (title, pages) VALUES (:title, :pages)");

$stmt->bindValue(':title', $title, PDO::PARAM_STR);
$stmt->bindValue(':pages', $pages, PDO::PARAM_INT);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    header('Location: index.php?success=book_added');
    exit;
} else {
    header('Location: index.php?error=insert_failed');
    exit;
}

