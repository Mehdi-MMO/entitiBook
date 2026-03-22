<?php
include '../../Controller/BookController.php';
$bookC = new BookController();

// Check if the user submitted a search query
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $list = $bookC->searchBooks($_GET['search']);
} else {
    $list = $bookC->listBooks();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<title>Books - EspritBook University Library</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="assets/css/normalize.css">
	<link rel="stylesheet" type="text/css" href="assets/icomoon/icomoon.css">
	<link rel="stylesheet" type="text/css" href="assets/css/vendor.css">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div id="header-wrap">
    	<header id="header">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-2">
						<div class="main-logo">
							<a href="index.html"><img src="images/logoEspritBook.png" alt="logo" width="40%" height="50%"></a>
						</div>
					</div>
					<div class="col-md-10">
						<nav id="navbar">
							<div class="main-menu stellarnav">
								<ul class="menu-list">
									<li class="menu-item"><a href="index.html">Home</a></li>
									<li class="menu-item active"><a href="bookList.php">Books</a></li>
									<li class="menu-item"><a href="#about" class="nav-link">About</a></li>
									<li class="menu-item"><a href="#contact" class="nav-link">Contact</a></li>
									<li class="menu-item"><a href="../BackOffice/bookList.php" class="nav-link">Dashboard</a></li>
								</ul>
							</div>
						</nav>
					</div>
				</div>
			</div>
		</header>
	</div>

	<section id="hero" class="hero">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="hero-content text-center">
						<h1 class="h1">Our Book Collection</h1>
						<p class="hero-desc">Discover our extensive collection of books covering various topics and categories</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section id="books" class="books section-padding">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="section-title text-center">
						<h2 class="h2">Available Books</h2>
						<p>Browse through our collection of books</p>
					</div>
				</div>
			</div>

            <div class="row mb-5 justify-content-center">
                <div class="col-md-8">
                    <form method="GET" action="bookList.php" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Search by title, author, or category..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="bookList.php" class="btn btn-outline-secondary ms-2">Reset</a>
                    </form>
                </div>
            </div>
            <div class="row">
                <?php if (count($list) > 0): ?>
                    <?php foreach($list as $book): ?>
                    <?php
                        $statusClass = ($book['status'] == 'Disponible') ? 'available' : 'unavailable';
                        $statusText = ($book['status'] == 'Disponible') ? 'Available' : 'Unavailable';
                    ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="book-card">
                            <div class="book-image">
                                <img src="images/product-item1.jpg" alt="<?= htmlspecialchars($book['title']) ?>" class="img-fluid">
                                <div class="book-status <?= $statusClass ?>">
                                    <?= $statusText ?>
                                </div>
                            </div>
                            <div class="book-content p-3">
                                <h4 class="book-title"><?= htmlspecialchars($book['title']) ?></h4>
                                <p class="book-author">by <?= htmlspecialchars($book['author']) ?></p>
                                <div class="book-details">
                                    <div class="book-info d-flex justify-content-between">
                                        <span class="info-label fw-bold">Category:</span>
                                        <span class="info-value"><?= htmlspecialchars($book['category']) ?></span>
                                    </div>
                                    <div class="book-info d-flex justify-content-between">
                                        <span class="info-label fw-bold">Language:</span>
                                        <span class="info-value"><?= htmlspecialchars($book['langue']) ?></span>
                                    </div>
                                    <div class="book-info d-flex justify-content-between">
                                        <span class="info-label fw-bold">Date:</span>
                                        <span class="info-value"><?= htmlspecialchars($book['publicationDate']) ?></span>
                                    </div>
                                    <div class="book-info d-flex justify-content-between">
                                        <span class="info-label fw-bold">Copies:</span>
                                        <span class="info-value"><?= htmlspecialchars($book['copies']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">No books found matching your search.</p>
                    </div>
                <?php endif; ?>
			</div>
		</div>
	</section>

	<footer id="footer" class="footer bg-dark text-white py-5">
		<div class="container text-center">
			<p>&copy; 2026 EspritBook University Library. All rights reserved.</p>
		</div>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
	<script src="assets/js/jquery-1.11.0.min.js"></script>
	<script src="assets/js/plugins.js"></script>
	<script src="assets/js/script.js"></script>
</body>
</html>