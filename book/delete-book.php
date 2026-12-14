<?php
require '../connect.php';
require_once '../src/Entity/Book.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $id = new Book($_POST['id'], '', 0, 0, 0, null);
    $requete = $pdo->prepare('DELETE FROM livres WHERE id = ?');
    $requete->execute([$id->getId()]);
    header('Location: list.php');
exit;
}