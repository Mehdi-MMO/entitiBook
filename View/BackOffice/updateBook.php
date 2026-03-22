<?php
include '../../Controller/BookController.php';
$bookC = new BookController();
$error = "";

if (isset($_GET['id'])) {
    $currentBook = $bookC->getBookById($_GET['id']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updatedBook = new Book(
        $_GET['id'],
        $_POST['title'],
        $_POST['author'],
        $_POST['publicationDate'],
        $_POST['language'],
        $_POST['status'],
        $_POST['copies'],
        $_POST['category']
    );
    $bookC->updateBook($updatedBook, $_GET['id']);
    header('Location: bookList.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modifier un Livre</title>
</head>
<body>
    <h2>Modifier le Livre</h2>
    <?php if(isset($currentBook) && $currentBook): ?>
    <form method="POST">
        <label>Titre:</label>
        <input type="text" name="title" value="<?= $currentBook['title'] ?>" required><br><br>

        <label>Auteur:</label>
        <input type="text" name="author" value="<?= $currentBook['author'] ?>" required><br><br>

        <label>Date de Publication:</label>
        <input type="date" name="publicationDate" value="<?= $currentBook['publicationDate'] ?>" required><br><br>

        <label>Langue:</label>
        <input type="radio" name="language" value="FR" <?= ($currentBook['langue'] == 'FR') ? 'checked' : '' ?>> FR
        <input type="radio" name="language" value="AN" <?= ($currentBook['langue'] == 'AN') ? 'checked' : '' ?>> AN<br><br>

        <label>Statut:</label>
        <select name="status">
            <option value="Disponible" <?= ($currentBook['status'] == 'Disponible') ? 'selected' : '' ?>>Disponible</option>
            <option value="Indisponible" <?= ($currentBook['status'] == 'Indisponible') ? 'selected' : '' ?>>Indisponible</option>
        </select><br><br>

        <label>Exemplaires:</label>
        <input type="number" name="copies" value="<?= $currentBook['copies'] ?>" required><br><br>

        <label>Catégorie:</label>
        <input type="text" name="category" value="<?= $currentBook['category'] ?>" required><br><br>

        <button type="submit">Update Book</button>
    </form>
    <?php else: ?>
        <p>Livre introuvable.</p>
    <?php endif; ?>
</body>
</html>