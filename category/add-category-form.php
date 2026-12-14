<?php




$title = 'Ajouter une catégorie - Bibliothèque de livres';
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
        <h2 class="mt-5">Ajouter une Categorie</h2>
       
       
        <form class="mt-5 w-50 mx-auto" method="POST" action="add-category.php">
    <div class="mb-3 mt-5">
        <label>Catégorie</label>
        <input type="text" name="nom" class="form-control mt-5">
    </div>

    <button type="submit" class="btn btn-ajouter mt-5">Ajouter</button>
    </form>
    </main>
     
      </body>
      

      <?php require '../footer.php'; ?>