<?php

require '../connect.php';
require_once '../src/Entity/Book.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $titre = $_POST['titre'];
    $annee = $_POST['annee'];
    $categorie_id = $_POST['categorie_id'];
    $auteur_id = $_POST['auteur_id'];

    $book = new Book($id, $titre, $categorie_id, $auteur_id, $annee, null);

    $requete = $pdo->prepare(
        'UPDATE livres 
        SET titre = ?, annee = ?, categorie_id = ?, auteur_id = ?
        WHERE id = ?'
    );

    $requete->execute([
    $book->getTitle(),
    $book->getYear(),
    $book->getCategoryId(),
    $book->getAuthorId(),
    $book->getId()
]);

    header('Location: list.php');
    exit;
}