<?php
// Fonctions communes aux contrôleurs.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirige vers la page de connexion si personne n'est connecté.
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /challengehub/app/views/login.php");
        exit();
    }
}

// Enregistre une image envoyée par formulaire et renvoie son nom, ou null.
// Sécurité : seules les vraies images (jpg, png, gif, webp) sont acceptées et le nom
// est généré aléatoirement. Sans cela, un utilisateur pourrait envoyer un fichier .php
// et l'exécuter sur le serveur.
function save_upload($field) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($_FILES[$field]['size'] > 4 * 1024 * 1024) {
        return null; // 4 Mo maximum
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    $info = @getimagesize($_FILES[$field]['tmp_name']);
    if ($info === false || !isset($allowed[$info['mime']])) {
        return null;
    }

    $dir = __DIR__ . "/../public/images/";
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = bin2hex(random_bytes(8)) . "." . $allowed[$info['mime']];
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dir . $name)) {
        return null;
    }
    return $name;
}

// Accepte seulement les liens http(s) (évite les liens javascript:).
function clean_link($url) {
    $url = trim((string)$url);
    if ($url === '') return null;
    return preg_match('#^https?://#i', $url) ? $url : null;
}
