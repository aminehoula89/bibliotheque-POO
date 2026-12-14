<?php

require '../connect.php';
require_once '../src/Entity/Author.php';

$id = $_GET['id'];

$requete = $pdo->prepare('SELECT * FROM auteurs WHERE id = ?');
$requete->execute([$id]);

$auteur = $requete->fetch(PDO::FETCH_ASSOC);

if (!$auteur) {
    die('Auteur introuvable');
}

$author = new Author(
    $auteur['id'],
    $auteur['nom'],
    $auteur['naissance'],
    $auteur['nationalite']
);
$title = 'Modifier un auteur - Bibliothèque de livres';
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
                <li><a href="list.php">Auteurs</a></li>
                <li><a href="../category/list.php">Catégorie</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">

                    <form action="update-author.php" method="POST">

                        <input type="hidden" name="id" value="<?= $auteur['id'] ?>">

                        <div class="mb-4">
                            <label class="form-label">Nom de l'auteur</label>
                            <form action="update-author.php" method="POST">

    <input type="hidden" name="id" value="<?= $author->getId() ?>">

    <div class="mb-4">
        <label class="form-label">Nom de l'auteur</label>
        <input type="text" class="form-control" name="nom"
            value="<?= $author->getName() ?>">
    </div>

    <div class="mb-4">
        <label class="form-label">Année de naissance</label>
        <input type="number" class="form-control" name="naissance"
            value="<?= $author->getYearBorn() ?>">
    </div>

    <div class="mb-4">
        <label class="form-label">Nationalité</label>
        <input type="text" class="form-control" name="nationalite"
            value="<?= $author->getCountry() ?>">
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