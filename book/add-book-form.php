
<?php

require '../connect.php';

$pdo = new PDO(DNS, USER, PASS);

$requeteCategories = $pdo->query('SELECT * FROM categories ORDER BY id');
$categories = $requeteCategories->fetchAll(PDO::FETCH_ASSOC);

$requeteAuteurs = $pdo->query('SELECT * FROM auteurs ORDER BY id');
$auteurs = $requeteAuteurs->fetchAll(PDO::FETCH_ASSOC);

$title = 'Ajouter un livre - Bibliothèque de livres';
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

    <form method="POST" action="add-book.php" enctype="multipart/form-data">

        <div class="row">

            <div class="col-md-6">
                <div class="mb-3">
                    <h2 class="mt-5">Couverture du livre</h2>

                    <div class="border rounded mb-3 cadre-photo mx-auto"></div>

                    <input type="file" name="image" class="form-control w-50 mx-auto" accept="image/*">
                </div>
            </div>

            <div class="col-md-6">
                <h2 class="mt-5">Ajouter un livre</h2>

                <div class="w-50 mx-auto mt-5">

                    <div class="mb-3">
                        <label>Titre du livre</label>
                        <input type="text" name="titre" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Catégorie</label>
                        <select name="categorie_id" class="form-select">
                            <option selected disabled></option>

                            <?php foreach ($categories as $categorie) { ?>
                                <option value="<?= $categorie['id'] ?>">
                                    <?= $categorie['nom'] ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Auteur</label>
                        <select name="auteur_id" class="form-select">
                            <option selected disabled></option>

                            <?php foreach ($auteurs as $auteur) { ?>
                                <option value="<?= $auteur['id'] ?>">
                                    <?= $auteur['nom'] ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Année</label>
                        <input type="number" name="annee" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-ajouter mt-5">
                        Ajouter le livre
                    </button>

                </div>
            </div>

        </div>

    </form>

</main>

<?php require '../footer.php'; ?>
