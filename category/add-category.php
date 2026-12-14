<?php


require '../connect.php';
require_once '../src/Entity/Category.php';


$pdo = new PDO(DNS, USER, PASS);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category = new Category(0, $_POST['nom'], 0);

    $requete = $pdo->prepare('INSERT INTO categories (nom) VALUES (:nom)');

    $requete->execute([
    'nom' => $category->getCategory()
]);
header('Location: list.php');
    exit;
}