<?php
require_once "../controller/book.php";
$book = new Book();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = $_POST['action'] ?? '';
    $cover   = trim($_POST['cover'] ?? '');
    $title   = trim($_POST['title'] ?? '');
    $author  = trim($_POST['author'] ?? '');
    $edition = trim($_POST['edition'] ?? '');
    $stock   = (int) ($_POST['stock'] ?? 0);

    if ($action === 'create') {
        $book->createBook($cover, $title, $author, $edition, $stock);
    } elseif ($action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        $book->updateBook($id, $cover, $title, $author, $edition, $stock);
    }
}

header("Location: ../index.php");
exit;