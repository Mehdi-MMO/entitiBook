<?php
class Book {
    private $id;
    private $title;
    private $author;
    private $publicationDate;
    private $langue;
    private $status;
    private $copies;
    private $category;

    public function __construct($id, $title, $author, $publicationDate, $langue, $status, $copies, $category) {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->publicationDate = $publicationDate;
        $this->langue = $langue;
        $this->status = $status;
        $this->copies = $copies;
        $this->category = $category;
    }

    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function getAuthor() { return $this->author; }
    public function getPublicationDate() { return $this->publicationDate; }
    public function getLangue() { return $this->langue; }
    public function getStatus() { return $this->status; }
    public function getCopies() { return $this->copies; }
    public function getCategory() { return $this->category; }

    public function show() {
        echo "<table border='1' style='border-collapse: collapse; width: 100%; text-align: left;'>";
        echo "<tr style='background-color: #f2f2f2;'><th>ID</th><th>Title</th><th>Author</th><th>Date</th><th>Lang</th><th>Status</th><th>Copies</th><th>Category</th></tr>";
        echo "<tr>";
        echo "<td>{$this->id}</td>";
        echo "<td>{$this->title}</td>";
        echo "<td>{$this->author}</td>";
        echo "<td>{$this->publicationDate}</td>";
        echo "<td>{$this->langue}</td>";
        echo "<td>{$this->status}</td>";
        echo "<td>{$this->copies}</td>";
        echo "<td>{$this->category}</td>";
        echo "</tr>";
        echo "</table>";
    }
}
?>