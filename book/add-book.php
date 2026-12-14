

<?php

require '../connect.php';
require_once '../src/Entity/Book.php';

$pdo = new PDO(DNS, USER, PASS);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = $_POST['titre'];
    $categorie_id = $_POST['categorie_id'];
    $auteur_id = $_POST['auteur_id'];
    $annee = $_POST['annee'];

    $image = null;

    if (!empty($_FILES['image']['name'])) {

        $image = uniqid() . '_' . $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            '../image/' . $image
        );
    }
          $book = new Book(0, $titre, $categorie_id, $auteur_id, $annee, $image);
         $requete = $pdo->prepare('
        INSERT INTO livres (titre, categorie_id, auteur_id, annee, image)
        VALUES (:titre, :categorie_id, :auteur_id, :annee, :image)
    ');

   $requete->execute([
    'titre' => $book->getTitle(),
    'categorie_id' => $book->getCategoryId(),
    'auteur_id' => $book->getAuthorId(),
    'annee' => $book->getYear(),
    'image' => $book->getImg()
]);
    header('Location: list.php');
    exit;
}

