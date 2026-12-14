
<?php

 require '../connect.php';
 require_once '../src/Entity/Book.php';

$requete = $pdo->query('
    SELECT 
        livres.id,
        livres.titre,
        livres.categorie_id,
        livres.auteur_id,
        livres.annee,
        livres.image,
        categories.nom AS categorie,
        auteurs.nom AS auteur
    FROM livres
    JOIN categories ON livres.categorie_id = categories.id
    JOIN auteurs ON livres.auteur_id = auteurs.id
    ORDER BY livres.id
');

$livres = $requete->fetchAll(PDO::FETCH_ASSOC);

$books = [];

foreach ($livres as $livre) {
    $books[] = new Book(
        $livre['id'],
        $livre['titre'],
        $livre['categorie_id'],
        $livre['auteur_id'],
        $livre['annee'],
        $livre['image']
    );

    
}


$title = 'Livres - Bibliothèque de livres';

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
       <a href="add-book-form.php" class="btn btn-ajouter mt-5">Ajouter un livre</a>

        <table class="table mt-5" >
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Livre</th>
                    <th>Catégorie</th>
                    <th>Auteur</th>
                    <th>Année</th>
                    <th>Action</th>
                </tr>
            </thead>
            

            <tbody>
   
                   <?php for ($i = 0; $i < count($books); $i++) { ?>
        
                     <tr>
                       <td><?= $books[$i]->getId() ?></td>
                       <td><?= $books[$i]->getTitle() ?></td>
                       
                       <td><?= $livres[$i]['categorie'] ?></td>
                       <td><?= $livres[$i]['auteur'] ?></td>
                       <td><?= $books[$i]->getYear() ?></td>
             <td>
                <div class="d-flex gap-2 justify-content-center">

                        <a href="edit-book.php?id=<?= $books[$i]->getId() ?>" class="btn btn-warning">Modifier</a>

                 <form action="delete-book.php" method="POST">
                         <input type="hidden" name="id" value="<?= $books[$i]->getId() ?>">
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


























