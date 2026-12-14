<?php



$title = 'Ajouter un auteur - Bibliothèque de livres';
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
        <h2 class="mt-5">Ajouter un auteur</h2>

        <form class="w-50 mx-auto mt-5" method="POST" action="add-author.php">
            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control">
            </div>

            <div class="mb-3">
                <label>Naissance</label>
                <input type="number" name="naissance" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nationalité</label>
                <input type="text" name="nationalite" class="form-control">
            </div>

            <button type="submit" class="btn btn-ajouter mt-5">Ajouter</button>
        </form>
    </main>

      <?php require '../footer.php'; ?>