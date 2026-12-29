<?php
/**
 * Configuration générale de l'application
 */

// Force l'encodage UTF-8 pour tout PHP
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
mb_language('uni');
mb_regex_encoding('UTF-8');
ini_set('default_charset', 'UTF-8');

// Démarrage de la session si pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Définition des constantes
define('BASE_URL', 'http://localhost:8888/marche%20local/');
define('SITE_NAME', 'Jënd-Jaay');
define('UPLOAD_PATH', __DIR__ . '/../assets/images/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Fuseau horaire du Sénégal
date_default_timezone_set('Africa/Dakar');

// Affichage des erreurs (à désactiver en production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inclusion de la base de données
require_once __DIR__ . '/database.php';

// Inclusion des fonctions utilitaires
require_once __DIR__ . '/../includes/functions.php';

// Fonction pour charger automatiquement les classes
spl_autoload_register(function ($class_name) {
    $file = __DIR__ . '/../classes/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

