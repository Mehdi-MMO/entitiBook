<?php
include '../../Controller/BookController.php';
$bookC = new BookController();
$books = $bookC->listBooks();
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h2>Tableau de Bord : Liste des Livres</h2>
    <a href="addBook.php" class="btn btn-success mb-3">Ajouter un nouveau livre</a>
    
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Date</th>
                <th>Langue</th>
                <th>Statut</th>
                <th>Exemplaires</th>
                <th>Catégorie</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
            <tr>
                <td><?= htmlspecialchars($book['id']) ?></td>
                <td><?= htmlspecialchars($book['title']) ?></td>
                <td><?= htmlspecialchars($book['author']) ?></td>
                <td><?= htmlspecialchars($book['publicationDate']) ?></td>
                <td><?= htmlspecialchars($book['langue']) ?></td>
                <td><?= htmlspecialchars($book['status']) ?></td>
                <td><?= htmlspecialchars($book['copies']) ?></td>
                <td><?= htmlspecialchars($book['category']) ?></td>
                <td>
                    <a href="updateBook.php?id=<?= $book['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="delBook.php?id=<?= $book['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Sûr de vouloir supprimer ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>