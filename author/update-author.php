<?php

require '../connect.php';
require_once '../src/Entity/Author.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $author = new Author(
    $_POST['id'],
    $_POST['nom'],
    $_POST['naissance'],
    $_POST['nationalite']
);

    $requete = $pdo->prepare(
        'UPDATE auteurs SET nom = ?, naissance = ?, nationalite = ? WHERE id = ?'
    );

    $requete->execute([
    $author->getName(),
    $author->getYearBorn(),
    $author->getCountry(),
    $author->getId()
]);

    header('Location: list.php');
    exit;
}