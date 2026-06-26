<?php
// ============================================================
// IMMO HOME - Tests Unitaires (ENF-9 : min. 5 tests)
// Exécuter : php tests/UnitTests.php
// ============================================================

require_once dirname(__DIR__) . '/core/Auth.php';

// Couleurs console
define('GREEN', "\033[32m");
define('RED',   "\033[31m");
define('RESET', "\033[0m");
define('BOLD',  "\033[1m");

$passed = 0;
$failed = 0;

function assertTrue(bool $condition, string $testName): void {
    global $passed, $failed;
    if ($condition) {
        echo GREEN . "  ✔ PASS" . RESET . " — $testName\n";
        $passed++;
    } else {
        echo RED . "  ✘ FAIL" . RESET . " — $testName\n";
        $failed++;
    }
}

function assertEquals($expected, $actual, string $testName): void {
    assertTrue($expected === $actual, "$testName [attendu: " . var_export($expected,true) . ", obtenu: " . var_export($actual,true) . "]");
}

echo BOLD . "\n========================================\n";
echo "  IMMO HOME - Tests Unitaires\n";
echo "========================================\n\n" . RESET;

// ============================================================
// TEST 1 : Hashage et vérification du mot de passe
// ============================================================
echo BOLD . "Groupe 1 : Sécurité - Mots de passe\n" . RESET;

$password = 'MonMotDePasse2025!';
$hash = Auth::hashPassword($password);

assertTrue(
    password_get_info($hash)['algoName'] === 'bcrypt',
    "Le hash doit utiliser bcrypt"
);

assertTrue(
    Auth::verifyPassword($password, $hash),
    "La vérification du bon mot de passe doit réussir"
);

assertTrue(
    !Auth::verifyPassword('MauvaisMotDePasse', $hash),
    "La vérification d'un mauvais mot de passe doit échouer"
);

assertTrue(
    strlen($hash) >= 60,
    "Le hash bcrypt doit avoir au moins 60 caractères"
);

// ============================================================
// TEST 2 : Validation email
// ============================================================
echo BOLD . "\nGroupe 2 : Validation des données\n" . RESET;

function validateEmail(string $email): bool {
    return (bool) filter_var(trim($email), FILTER_VALIDATE_EMAIL);
}

assertTrue(validateEmail('test@immohome.bf'), "Email valide accepté");
assertTrue(!validateEmail('pas-un-email'),   "Email sans @ rejeté");
assertTrue(!validateEmail(''),               "Email vide rejeté");
assertTrue(!validateEmail('@domaine.com'),   "Email sans nom rejeté");
assertTrue(validateEmail('user+tag@sub.domaine.com'), "Email complexe valide");

// ============================================================
// TEST 3 : Logique statut annonce
// ============================================================
echo BOLD . "\nGroupe 3 : Logique métier - Statuts annonces\n" . RESET;

function transitionStatutValide(string $statut_actuel, string $action): string|false {
    $transitions = [
        'en_attente' => ['valider' => 'publiee', 'refuser' => 'refusee'],
        'publiee'    => ['retirer' => 'retiree'],
        'retiree'    => [],
        'refusee'    => [],
    ];
    return $transitions[$statut_actuel][$action] ?? false;
}

assertEquals('publiee',  transitionStatutValide('en_attente', 'valider'), "en_attente + valider → publiee");
assertEquals('refusee',  transitionStatutValide('en_attente', 'refuser'), "en_attente + refuser → refusee");
assertEquals('retiree',  transitionStatutValide('publiee', 'retirer'),    "publiee + retirer → retiree");
assertEquals(false,      transitionStatutValide('retiree', 'valider'),    "Transition impossible retournée false");
assertEquals(false,      transitionStatutValide('publiee', 'refuser'),    "Publication ne peut pas être refusée directement");

// ============================================================
// TEST 4 : Logique statut visite
// ============================================================
echo BOLD . "\nGroupe 4 : Logique métier - Statuts visites\n" . RESET;

function statutVisiteValide(string $statut): bool {
    return in_array($statut, ['en_attente', 'validee', 'refusee'], true);
}

function peutTraiterVisite(string $statut): bool {
    return $statut === 'en_attente';
}

assertTrue(statutVisiteValide('en_attente'),   "Statut 'en_attente' valide");
assertTrue(statutVisiteValide('validee'),       "Statut 'validée' valide");
assertTrue(statutVisiteValide('refusee'),       "Statut 'refusée' valide");
assertTrue(!statutVisiteValide('annulee'),      "Statut 'annulée' invalide");
assertTrue(peutTraiterVisite('en_attente'),     "Visite en attente peut être traitée");
assertTrue(!peutTraiterVisite('validee'),       "Visite déjà validée ne peut pas être retraitée");

// ============================================================
// TEST 5 : Validation données propriété
// ============================================================
echo BOLD . "\nGroupe 5 : Validation propriété\n" . RESET;

function validerPropriete(array $data): array {
    $errors = [];
    if (empty(trim($data['titre'] ?? ''))) $errors[] = 'titre_vide';
    if (!in_array($data['type'] ?? '', ['terrain','batiment','appartement','villa','commerce','bureau'])) $errors[] = 'type_invalide';
    if (!in_array($data['option_bien'] ?? '', ['location','vente'])) $errors[] = 'option_invalide';
    if (empty($data['usage_bien'] ?? [])) $errors[] = 'usage_vide';
    if (empty(trim($data['zone_geographique'] ?? ''))) $errors[] = 'zone_vide';
    if (($data['prix'] ?? 0) <= 0) $errors[] = 'prix_invalide';
    return $errors;
}

$valide = [
    'titre'             => 'Belle villa Ouaga 2000',
    'type'              => 'villa',
    'option_bien'       => 'location',
    'usage_bien'        => ['residence'],
    'zone_geographique' => 'Ouaga 2000',
    'prix'              => 500000,
];
assertEquals([], validerPropriete($valide), "Propriété valide n'a pas d'erreurs");

$invalide = ['titre' => '', 'type' => 'maison', 'option_bien' => '', 'usage_bien' => [], 'zone_geographique' => '', 'prix' => -100];
$errors = validerPropriete($invalide);
assertTrue(in_array('titre_vide', $errors),    "Titre vide détecté");
assertTrue(in_array('type_invalide', $errors), "Type invalide détecté");
assertTrue(in_array('prix_invalide', $errors), "Prix négatif détecté");

// ============================================================
// TEST 6 : Formatage prix
// ============================================================
echo BOLD . "\nGroupe 6 : Formatage\n" . RESET;

function formatPrix(float $prix): string {
    return number_format($prix, 0, ',', ' ') . ' FCFA';
}

assertEquals('500 000 FCFA', formatPrix(500000), "Formatage 500 000 FCFA");
assertEquals('1 500 000 FCFA', formatPrix(1500000), "Formatage 1 500 000 FCFA");
assertEquals('0 FCFA', formatPrix(0), "Formatage 0 FCFA");

// ============================================================
// TEST 7 : Contrôle d'accès par rôle
// ============================================================
echo BOLD . "\nGroupe 7 : Contrôle d'accès\n" . RESET;

function peutAcceder(string $role, string $ressource): bool {
    $acl = [
        'manager' => ['utilisateurs', 'affectations', 'annonces', 'dashboard', 'statistiques'],
        'agent'   => ['annonces', 'visites', 'clients', 'dashboard'],
        'bailleur'=> ['mes_annonces', 'nouvelle_annonce', 'dashboard'],
        'client'  => ['favoris', 'visites', 'profil', 'dashboard'],
    ];
    return in_array($ressource, $acl[$role] ?? [], true);
}

assertTrue(peutAcceder('manager', 'utilisateurs'),    "Manager accède aux utilisateurs");
assertTrue(!peutAcceder('client', 'utilisateurs'),    "Client ne peut pas accéder aux utilisateurs");
assertTrue(!peutAcceder('bailleur', 'affectations'),  "Bailleur ne peut pas gérer les affectations");
assertTrue(peutAcceder('agent', 'annonces'),          "Agent peut gérer les annonces");
assertTrue(peutAcceder('client', 'favoris'),          "Client peut gérer ses favoris");
assertTrue(!peutAcceder('agent', 'mes_annonces'),     "Agent ne peut pas gérer les annonces bailleur");

// ============================================================
// RÉSUMÉ
// ============================================================
echo BOLD . "\n========================================\n";
echo "  Résultats : " . GREEN . "$passed réussi(s)" . RESET . BOLD . " / " . RED . "$failed échoué(s)\n" . RESET;
echo BOLD . "========================================\n\n" . RESET;

exit($failed > 0 ? 1 : 0);
