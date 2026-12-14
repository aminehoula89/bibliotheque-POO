


<?php

require '../connect.php';
require '../src/Entity/Author.php';
$pdo = new PDO(DNS, USER, PASS);

$requete = $pdo->query('SELECT * FROM auteurs ORDER BY id');
$auteurs = $requete->fetchAll(PDO::FETCH_ASSOC);

$authors = [];
foreach ($auteurs as $auteur) {
    $authors[] = new Author(
        $auteur['id'],
        $auteur['nom'],
        $auteur['naissance'],
        $auteur['nationalite']
    );
}

$title = 'Auteurs - Bibliothèque de livres';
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
                <a href="../category/list.php">Catégorie</a>
            </ul>
        </nav>
    </header>

    <main>

    <?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'suppression') { ?>
    <div class="alert alert-danger mt-3">
        Impossible de supprimer cet auteur : il possède encore des livres.
    </div>
     <?php } ?>
     
       <a href="author.php" class="btn btn-ajouter mt-5">Ajouter un auteur</a>

        <table class="table mt-5">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Naissance</th>
                    <th>Nationalité</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php for ($i = 0; $i < count($authors); $i++) { ?>
    <tr>
        <td><?= $authors[$i]->getId() ?></td>
        <td><?= $authors[$i]->getName() ?></td>
        <td><?= $authors[$i]->getYearBorn() ?></td>
        <td><?= $authors[$i]->getCountry() ?></td>
        <td>
            <div class="d-flex gap-2 justify-content-center">
                <a href="edit-author.php?id=<?= $authors[$i]->getId() ?>" class="btn btn-warning">Modifier</a>

                <form action="delete-author.php" method="POST">
                    <input type="hidden" name="id" value="<?= $authors[$i]->getId() ?>">
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </td>
    </tr>
<?php } ?>
            </tbody>
        </table>
    </main>

    
      <?php require '../footer.php'; ?>

