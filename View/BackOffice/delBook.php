<?php
include '../../Controller/BookController.php';
$bookC = new BookController();

if (isset($_GET['id'])) {
    $bookC->deleteBook($_GET['id']);
}
header('Location: bookList.php');
exit;
?>