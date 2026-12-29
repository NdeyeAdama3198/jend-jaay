<?php
/**
 * Page de déconnexion
 */
require_once __DIR__ . '/../config/config.php';

// Détruire toutes les données de session
session_unset();
session_destroy();

// Créer une nouvelle session pour le message
session_start();
$_SESSION['success'] = "Vous avez été déconnecté avec succès.";

// Rediriger vers la page de connexion
redirect(BASE_URL . 'auth/login.php');




