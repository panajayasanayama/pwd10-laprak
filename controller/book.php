<?php
require_once __DIR__ . '/../model/database.php';

class Book {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    public function getAllBooks() {
        $query = "SELECT * FROM books ORDER BY id DESC";
        $result = $this->db->query($query);
        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getBookById($id) {
        $stmt = $this->db->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function createBook($cover, $title, $author, $edition, $stock) {
        $stmt = $this->db->prepare("INSERT INTO books (cover, title, author, edition, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $cover, $title, $author, $edition, $stock);
        return $stmt->execute();
    }

    public function updateBook($id, $cover, $title, $author, $edition, $stock) {
        $stmt = $this->db->prepare("UPDATE books SET cover = ?, title = ?, author = ?, edition = ?, stock = ? WHERE id = ?");
        $stmt->bind_param("ssssii", $cover, $title, $author, $edition, $stock, $id);
        return $stmt->execute();
    }

    public function deleteBook($id) {
        $stmt = $this->db->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}