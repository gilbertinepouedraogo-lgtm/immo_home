<?php
// ============================================================
// IMMO HOME - Configuration WAMP
// Chemin physique : C:/wamp64/www/immo_home/
// URL d'accès     : http://localhost/immo_home/public/index.php
// ============================================================

define('DB_HOST',    'localhost');
define('DB_NAME',    'immo_home');
define('DB_USER',    'root');
define('DB_PASS',    '');           // vide par défaut sur WAMP
define('DB_CHARSET', 'utf8mb4');

// URL de base — conserver le /index.php pour compatibilité WAMP sans mod_rewrite
define('BASE_URL', 'http://localhost/immo_home/public/index.php/');

// URL de base SANS index.php — pour les fichiers statiques (images, css, js)
define('STATIC_URL', 'http://localhost/immo_home/public/');

define('BASE_PATH',   dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/public/images/uploads/');
define('UPLOAD_URL',  STATIC_URL . 'images/uploads/');

define('APP_NAME',    'Immo HOME');
define('APP_VERSION', '1.0.0');

// Erreurs visibles (désactiver en production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
