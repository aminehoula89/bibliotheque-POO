<?php

require '../connect.php';
require_once '../src/Entity/Category.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category = new Category($_POST['id'], '', 0);

    $requete = $pdo->prepare('DELETE FROM categories WHERE id = ?');

   $requete->execute([$category->getId()]);
    header('Location: list.php');
    exit;
}