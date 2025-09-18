<?php
// Configuration de base pour XAMPP (à ajuster si besoin)
$DB_HOST = 'localhost';
$DB_NAME = 'sportsmeet';
$DB_USER = 'root';
$DB_PASS = '';

// Établir une connexion MySQLi et retourner l'objet de connexion
function connexion_bd() {
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;
    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    if ($conn->connect_error) {
        die('Erreur de connexion à MySQL : ' . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

// Récupérer l'utilisateur connecté depuis les cookies
function utilisateur_connecte() {
    if (!empty($_COOKIE['user_id']) && !empty($_COOKIE['user_email'])) {
        return [
            'id' => intval($_COOKIE['user_id']),
            'email' => $_COOKIE['user_email']
        ];
    }
    return null;
}

// Exiger la connexion (redirige vers ajout.php si non connecté)
function exiger_connexion_ou_rediriger() {
    if (!utilisateur_connecte()) {
        header('Location: ajout.php');
        exit;
    }
}

?>
