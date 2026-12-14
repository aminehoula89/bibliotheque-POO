<?php

require '../connect.php';
require_once '../src/Entity/Author.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $author = new Author($_POST['id'], '', 0, '');

    $requete = $pdo->prepare('SELECT COUNT(*) FROM livres WHERE auteur_id = ?');
    $requete->execute([$id]);

    $nombre_livres = $requete->fetchColumn();

    if ($nombre_livres > 0) {

        header('Location: list.php?erreur=suppression');
        exit;
    }

    $requete = $pdo->prepare('DELETE FROM auteurs WHERE id = ?');
    $requete->execute([$author->getId()]);

    header('Location: list.php');
    exit;
}