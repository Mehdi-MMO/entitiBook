<?php
include(__DIR__ . '/../Config.php');
include(__DIR__ . '/../Model/Book.php');

class BookController {
    
    public function showBook($book) {
        $book->show();
    }

    public function listBooks() {
        $sql = "SELECT * FROM Book";
        $db = Config::getConnexion();
        try {
            $query = $db->query($sql);
            return $query->fetchAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function addBook(Book $book) {
        $sql = "INSERT INTO Book (title, author, publicationDate, langue, status, copies, category) 
                VALUES (:title, :author, :publicationDate, :langue, :status, :copies, :category)";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'publicationDate' => $book->getPublicationDate(),
                'langue' => $book->getLangue(),
                'status' => $book->getStatus(),
                'copies' => $book->getCopies(),
                'category' => $book->getCategory()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function deleteBook($id) {
        $sql = "DELETE FROM Book WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function getBookById($id) {
        $sql = "SELECT * FROM Book WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
            return $query->fetch();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function searchBooks($keyword) {
        $sql = "SELECT * FROM book WHERE title LIKE :keyword OR author LIKE :keyword OR category LIKE :keyword";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['keyword' => '%' . $keyword . '%']);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

    public function updateBook(Book $book, $id) {
        $sql = "UPDATE Book SET title = :title, author = :author, publicationDate = :publicationDate, langue = :langue, status = :status, copies = :copies, category = :category WHERE id = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'publicationDate' => $book->getPublicationDate(),
                'langue' => $book->getLangue(),
                'status' => $book->getStatus(),
                'copies' => $book->getCopies(),
                'category' => $book->getCategory(),
                'id' => $id
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}
?>