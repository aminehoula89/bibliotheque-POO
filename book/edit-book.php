
<?php

require '../connect.php';
require_once '../src/Entity/Book.php';

$id = $_GET['id'];

$requete = $pdo->prepare('SELECT * FROM livres WHERE id = ?');
$requete->execute([$id]);

$livreData = $requete->fetch(PDO::FETCH_ASSOC);

if (!$livreData) {
    die('Livre introuvable');
}
$livre = new Book(
    $livreData['id'],
    $livreData['titre'],
    $livreData['categorie_id'],
    $livreData['auteur_id'],
    $livreData['annee'],
    $livreData['image']
);
$requete = $pdo->query('SELECT * FROM categories');
$categories = $requete->fetchAll(PDO::FETCH_ASSOC);

$requete = $pdo->query('SELECT * FROM auteurs');
$auteurs = $requete->fetchAll(PDO::FETCH_ASSOC);

$title = 'Modifier un livre - Bibliothèque de livres';
$css = '../style.css';

require '../head.php';


?>

<body>

   <header>
        <h1>Bibliothèque de livres</h1>
        <nav>
            <ul>
                <li><a href="../index.html">Accueil</a></li>
                <li><a href="list.php">Livres</a></li>
                <li><a href="../author/list.php">Auteurs</a></li>
                <li><a href="../category/list.php">Catégorie</a></li>
            </ul>
        </nav>

    </header>

   
<main>
    <div class="container mt-5">

        <div class="row justify-content-center">
            <div class="col-md-8 text-center">

                <form action="update-book.php" method="POST">

                    <input type="hidden" name="id" value="<?= $livre->getId() ?>">

                    <div class="mb-4">
                        <label class="form-label">Titre du livre</label>
                        <input type="text" class="form-control" name="titre" value="<?= $livre->getTitle() ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Année</label>
                        <input type="number" class="form-control" name="annee" value="<?= $livre->getYear() ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Catégorie</label>
                        <select name="categorie_id" class="form-select">
                            <?php foreach ($categories as $categorie) { ?>
                                <option value="<?= $categorie['id'] ?>"
                                    <?= $categorie['id'] == $livre->getCategoryId() ? 'selected' : '' ?>>
                                    <?= $categorie['nom'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Auteur</label>
                        <select name="auteur_id" class="form-select">
                            <?php foreach ($auteurs as $auteur) { ?>
                                <option value="<?= $auteur['id'] ?>"
                                    <?= $auteur['id'] == $livre->getAuthorId() ? 'selected' : '' ?>>
                                    <?= $auteur['nom'] ?>
                                </option>
                            <?php } ?>
                        </select>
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

</body>
