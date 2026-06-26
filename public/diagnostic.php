<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
echo '<style>body{font-family:monospace;background:#111;color:#eee;padding:20px;line-height:1.8}
.ok{color:#2ecc71}.err{color:#e74c3c}.warn{color:#f39c12}
h2{color:#C9A84C;border-bottom:1px solid #333;padding-bottom:6px;margin-top:24px}</style>';
echo '<h1 style="color:#C9A84C">🏠 Immo HOME — Diagnostic</h1>';

$root = dirname(__DIR__);

// PHP
echo '<h2>PHP</h2>';
echo 'Version : <span class="ok">'.PHP_VERSION.'</span><br>';
foreach(['pdo','pdo_mysql','mbstring'] as $e){
    $ok = extension_loaded($e);
    echo $e.' : <span class="'.($ok?'ok':'err').'">'.($ok?'✔ OK':'✘ MANQUANT').'</span><br>';
}

// Fichiers clés
echo '<h2>Fichiers</h2>';
$checks = ['config/database.php','core/Database.php','core/Router.php','core/Auth.php',
    'controllers/HomeController.php','controllers/AuthController.php',
    'models/ProprieteModel.php','views/shared/home.php',
    'public/images/uploads'];
foreach($checks as $f){
    $exists = file_exists($root.'/'.$f);
    echo $f.' : <span class="'.($ok=$exists?'ok':'err').'">'.($exists?'✔':'✘ MANQUANT').'</span><br>';
}

// Dossier uploads
$up = $root.'/public/images/uploads';
echo '<br>uploads/ inscriptible : ';
if(!is_dir($up)) echo '<span class="err">✘ CRÉER LE DOSSIER</span>';
elseif(!is_writable($up)) echo '<span class="warn">⚠ Droits insuffisants</span>';
else echo '<span class="ok">✔ OK</span>';

// BDD
echo '<h2>Base de données</h2>';
require_once $root.'/config/database.php';
try{
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
        DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    echo 'Connexion : <span class="ok">✔ OK</span><br>';
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo 'Tables : <span class="ok">'.implode(', ',$tables).'</span><br>';
    if(in_array('utilisateurs',$tables)){
        $n = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
        echo 'Utilisateurs : <span class="ok">'.$n.'</span><br>';
    }
}catch(PDOException $e){
    echo '<span class="err">✘ '.$e->getMessage().'</span><br>';
    echo '<span class="warn">→ Vérifiez DB_USER/DB_PASS dans config/database.php et que la base existe</span>';
}

// Infos serveur
echo '<h2>Serveur Apache</h2>';
echo 'SCRIPT_NAME : '.htmlspecialchars($_SERVER['SCRIPT_NAME']).'<br>';
echo 'REQUEST_URI : '.htmlspecialchars($_SERVER['REQUEST_URI']).'<br>';
echo 'BASE_URL définie : <span class="ok">'.BASE_URL.'</span><br>';
$mods = function_exists('apache_get_modules') ? apache_get_modules() : [];
echo 'mod_rewrite : '.( in_array('mod_rewrite',$mods)
    ? '<span class="ok">✔ Actif</span>'
    : '<span class="warn">⚠ Statut inconnu — vérifier dans WAMP → Apache Modules</span>' ).'<br>';

echo '<br><br>
<a href="'.BASE_URL.'" style="color:#C9A84C;font-size:16px">→ Aller sur le site</a>
<br><br><small style="color:#555">Supprimer ce fichier avant mise en production.</small>';
