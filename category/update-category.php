<?php

require '../connect.php';

require_once '../src/Entity/Category.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category = new Category($_POST['id'], $_POST['nom'], 0);
    $requete = $pdo->prepare(
        'UPDATE categories SET nom = ? WHERE id = ?'
    );

    $requete->execute([
    $category->getCategory(),
    $category->getId()
]);
    header('Location: list.php');
    exit;
}