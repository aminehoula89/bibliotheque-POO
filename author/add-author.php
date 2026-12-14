<?php

require '../connect.php';
require_once '../src/Entity/Author.php';

$pdo = new PDO(DNS, USER, PASS);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

   $author = new Author(
    0,
    $_POST['nom'],
    $_POST['naissance'],
    $_POST['nationalite']
);
    $requete = $pdo->prepare('
        INSERT INTO auteurs (nom, naissance, nationalite)
        VALUES (:nom, :naissance, :nationalite)
    ');

    $requete->execute([
    'nom' => $author->getName(),
    'naissance' => $author->getYearBorn(),
    'nationalite' => $author->getCountry()
]);

    header('Location: list.php');
    exit;
}