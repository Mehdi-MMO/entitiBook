<?php
include '../../Controller/BookController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookC = new BookController();
    $book = new Book(
        null,
        $_POST['title'],
        $_POST['author'],
        $_POST['publicationDate'],
        $_POST['language'],
        $_POST['status'],
        $_POST['copies'],
        $_POST['category']
    );
    $bookC->addBook($book);
    header('Location: bookList.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Livre</title>
</head>
<body>
    <h2>Ajouter un Livre</h2>
    <form method="POST" id="addBookForm">
        <label>Titre:</label>
        <input type="text" name="title" id="title">
        <div id="titleMsg"></div><br>

        <label>Auteur:</label>
        <input type="text" name="author" id="author">
        <div id="authorMsg"></div><br>

        <label>Date de Publication:</label>
        <input type="date" name="publicationDate" id="publicationDate">
        <div id="dateMsg"></div><br>

        <label>Langue:</label>
        <input type="radio" name="language" value="FR"> FR
        <input type="radio" name="language" value="AN"> AN
        <div id="langMsg"></div><br>

        <label>Statut:</label>
        <select name="status" id="status">
            <option value="Disponible">Disponible</option>
            <option value="Indisponible">Indisponible</option>
        </select><br><br>

        <label>Exemplaires:</label>
        <input type="number" name="copies" id="copies"><br><br>

        <label>Catégorie:</label>
        <select name="category" id="category">
            <option value="Science">Science</option>
            <option value="Roman">Roman</option>
            <option value="Histoire">Histoire</option>
        </select><br><br>

        <button type="submit" onClick="validerFormulaire()">Add Book</button>
    </form>
    <script src="addBook.js"></script>
</body>
</html>