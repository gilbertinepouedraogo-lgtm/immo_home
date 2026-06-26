<?php
// ============================================================
// IMMO HOME - Front Controller
// ============================================================

// Afficher les erreurs (retirer en production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('ROOT', dirname(__DIR__));

// Chargement config
require_once ROOT . '/config/database.php';

// Autoload des classes core
require_once ROOT . '/core/Database.php';
require_once ROOT . '/core/Model.php';
require_once ROOT . '/core/Auth.php';
require_once ROOT . '/core/Router.php';

// Démarrage session
Auth::start();

// Initialisation du routeur
$router = new Router();

// ---- Routes publiques ----
$router->get('/',                   'HomeController', 'index');
$router->get('/propriete/{id}',     'HomeController', 'detail');

// ---- Authentification ----
$router->get('/login',              'AuthController', 'loginForm');
$router->post('/login',             'AuthController', 'loginPost');
$router->get('/register',           'AuthController', 'registerForm');
$router->post('/register',          'AuthController', 'registerPost');
$router->get('/logout',             'AuthController', 'logout');

// ---- Module Client ----
$router->get('/client/dashboard',           'ClientController', 'dashboard');
$router->get('/client/favoris',             'ClientController', 'favoris');
$router->post('/client/favori/toggle',      'ClientController', 'toggleFavori');
$router->get('/client/visites',             'ClientController', 'visites');
$router->post('/client/demande-visite',     'ClientController', 'demandeVisite');
$router->get('/client/profil',              'ClientController', 'profil');
$router->post('/client/profil/update',      'ClientController', 'updateProfil');

// ---- Module Bailleur ----
$router->get('/bailleur/dashboard',          'BailleurController', 'dashboard');
$router->get('/bailleur/annonces',           'BailleurController', 'annonces');
$router->get('/bailleur/nouvelle-annonce',   'BailleurController', 'nouvelleAnnonce');
$router->post('/bailleur/creer-annonce',     'BailleurController', 'creerAnnonce');
$router->get('/bailleur/modifier-annonce',   'BailleurController', 'modifierAnnonce');
$router->post('/bailleur/update-annonce',    'BailleurController', 'updateAnnonce');
$router->post('/bailleur/supprimer-annonce', 'BailleurController', 'supprimerAnnonce');
$router->get('/bailleur/profil',             'BailleurController', 'profil');
$router->post('/bailleur/profil/update',     'BailleurController', 'updateProfil');

// ---- Module Agent ----
$router->get('/agent/dashboard',             'AgentController', 'dashboard');
$router->get('/agent/annonces',              'AgentController', 'annonces');
$router->post('/agent/valider-annonce',      'AgentController', 'validerAnnonce');
$router->post('/agent/refuser-annonce',      'AgentController', 'refuserAnnonce');
$router->get('/agent/visites',               'AgentController', 'visites');
$router->post('/agent/traiter-visite',       'AgentController', 'traiterVisite');
$router->get('/agent/clients',               'AgentController', 'clients');
$router->get('/agent/ajouter-propriete',     'AgentController', 'ajouterPropriete');
$router->post('/agent/creer-propriete',      'AgentController', 'creerPropriete');

// ---- Module Manager ----
$router->get('/manager/dashboard',                     'ManagerController', 'dashboard');
$router->get('/manager/utilisateurs',                  'ManagerController', 'utilisateurs');
$router->post('/manager/creer-utilisateur',            'ManagerController', 'creerUtilisateur');
$router->post('/manager/supprimer-utilisateur',        'ManagerController', 'supprimerUtilisateur');
$router->post('/manager/modifier-statut-utilisateur',  'ManagerController', 'modifierStatutUtilisateur');
$router->get('/manager/affectations',                  'ManagerController', 'affectations');
$router->post('/manager/affecter',                     'ManagerController', 'affecter');
$router->get('/manager/annonces',                      'ManagerController', 'annonces');
$router->post('/manager/retirer-annonce',              'ManagerController', 'retirerAnnonce');

// Dispatch
$router->dispatch();
