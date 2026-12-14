



<?php

require '../connect.php';
require '../src/Entity/Category.php';
$pdo = new PDO(DNS, USER, PASS);

$requete = $pdo->query('
    SELECT categories.id, categories.nom, COUNT(livres.id) AS nombre_livres
    FROM categories
    LEFT JOIN livres ON categories.id = livres.categorie_id
    GROUP BY categories.id, categories.nom
    ORDER BY categories.id
');

$categories = $requete->fetchAll(PDO::FETCH_ASSOC);

$categoriesObjets = [];

foreach ($categories as $categorie) {
    $categoriesObjets[] = new Category(
        $categorie['id'],
        $categorie['nom'],
        $categorie['nombre_livres']
    );
}

$title = 'Catégories - Bibliothèque de livres';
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

        <a href="add-category-form.php" class="btn btn-ajouter mt-5">
            Ajouter une catégorie
        </a>

        <table class="table mt-5">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Catégorie</th>
                    <th>Nombre de livres</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php for ($i = 0; $i < count($categoriesObjets); $i++) { ?>
    <tr>
        <td><?= $categoriesObjets[$i]->getId() ?></td>
        <td><?= $categoriesObjets[$i]->getCategory() ?></td>
        <td><?= $categoriesObjets[$i]->getNbrBook() ?></td>

        <td>
            <div class="d-flex gap-2 justify-content-center">
                <a href="edit-category.php?id=<?= $categoriesObjets[$i]->getId() ?>" class="btn btn-warning">Modifier</a>

                <form action="delete-category.php" method="POST">
                    <input type="hidden" name="id" value="<?= $categoriesObjets[$i]->getId() ?>">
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