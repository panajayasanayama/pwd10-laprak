<?php
require_once "../controller/book.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $book = new Book();
    $book->deleteBook((int) $_POST['id']);
}

header("Location: ../index.php");
exit;