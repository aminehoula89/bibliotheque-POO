<?php

require '../connect.php';
require_once '../src/Entity/Category.php';


$id = $_GET['id'];

$requete = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
$requete->execute([$id]);

$categorie = $requete->fetch(PDO::FETCH_ASSOC);

if (!$categorie) {
    die('Catégorie introuvable');
}

$category = new Category(
    $categorie['id'],
    $categorie['nom'],
    0
);

$title = 'Modifier une catégorie - Bibliothèque de livres';
$css = '../style.css';

require '../head.php';
?>

<body>

    <header>
        <h1>Bibliothèque de livres</h1>

        <nav>
            <ul>
                <li><a href="../index.html">Accueil</a></li>
                <li><a href="../book/list.php">Livres</a></li>
                <li><a href="../author/list.php">Auteurs</a></li>
                <li><a href="list.php">Catégorie</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">

                    <form action="update-category.php" method="POST">

                        <input type="hidden" name="id" value="<?= $category->getId() ?>">

                        <div class="mb-4">
                            <label class="form-label">Nom de la catégorie</label>
                            <input
                                type="text"
                                class="form-control"
                                name="nom"
                               value="<?= $category->getCategory() ?>" 
                        </div>

                        <button type="submit" class="btn btn-warning mt-5">
                            Enregistrer les modifications
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </main>

    <?php require '../footer.php'; ?>