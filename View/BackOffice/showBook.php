<?php
require_once '../../Model/Book.php';

$book1 = new Book(1, "Test Title", "John Doe", "2024-01-01", "FR", "Disponible", 5, "Science");


var_dump($book1);


$book1->show();
?>