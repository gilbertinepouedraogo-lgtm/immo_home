<?php
// views/shared/header.php
require_once dirname(__DIR__, 2) . '/core/Auth.php';
Auth::start();
$currentRole = Auth::role();
$isLogged    = Auth::isLoggedIn();
$userName    = Auth::nom();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?>Immo HOME</title>
  <link rel="icon" href="<?= STATIC_URL ?>images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="<?= STATIC_URL ?>css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
  <div class="navbar-inner">
    <!-- Logo -->
    <a href="<?= BASE_URL ?>" class="navbar-logo">
      <div class="logo-icon">🏠</div>
      <span>Immo <span class="accent">HOME</span></span>
    </a>

    <!-- Navigation principale -->
    <?php
      $uri = strtok($_SERVER['REQUEST_URI'], '?');
      $qs  = $_SERVER['QUERY_STRING'] ?? '';
      // Extraire le segment de route après index.php/
      $route = '';
      if (preg_match('#index\.php/(.*)#', $uri, $m)) {
          $route = trim($m[1], '/');
      } elseif (preg_match('#index\.php$#', $uri)) {
          $route = '';
      } else {
          $route = trim($uri, '/');
      }
      $isHome     = $route === '' && strpos($qs, 'option=') === false;
      $isLocation = strpos($qs, 'option=location') !== false;
      $isVente    = strpos($qs, 'option=vente') !== false;
      $isEspace   = !$isHome && !$isLocation && !$isVente && (
                      str_starts_with($route, 'client/') ||
                      str_starts_with($route, 'bailleur/') ||
                      str_starts_with($route, 'agent/') ||
                      str_starts_with($route, 'manager/')
                    );
    ?>
    <div class="navbar-nav" id="navLinks">
      <a href="<?= BASE_URL ?>" class="<?= $isHome ? 'active' : '' ?>">
        <i class="fa fa-home"></i> Accueil
      </a>
      <a href="<?= BASE_URL ?>?type=&option=location" class="<?= $isLocation ? 'active' : '' ?>">
        <i class="fa fa-key"></i> Location
      </a>
      <a href="<?= BASE_URL ?>?type=&option=vente" class="<?= $isVente ? 'active' : '' ?>">
        <i class="fa fa-tag"></i> Vente
      </a>
      <?php if ($isLogged): ?>
        <?php if ($currentRole === 'client'): ?>
          <a href="<?= BASE_URL ?>client/dashboard" class="<?= $isEspace ? 'active' : '' ?>"><i class="fa fa-th-large"></i> Mon espace</a>
        <?php elseif ($currentRole === 'bailleur'): ?>
          <a href="<?= BASE_URL ?>bailleur/dashboard" class="<?= $isEspace ? 'active' : '' ?>"><i class="fa fa-building"></i> Mes annonces</a>
        <?php elseif ($currentRole === 'agent'): ?>
          <a href="<?= BASE_URL ?>agent/dashboard" class="<?= $isEspace ? 'active' : '' ?>"><i class="fa fa-user-tie"></i> Agent</a>
        <?php elseif ($currentRole === 'manager'): ?>
          <a href="<?= BASE_URL ?>manager/dashboard" class="<?= $isEspace ? 'active' : '' ?>"><i class="fa fa-chart-bar"></i> Manager</a>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <!-- Zone user -->
    <div class="navbar-user">
      <?php if ($isLogged): ?>
        <span class="user-name"><i class="fa fa-circle" style="color:var(--gold);font-size:8px;"></i> <?= htmlspecialchars($userName) ?></span>
        <a href="<?= BASE_URL ?>logout" class="btn btn-outline btn-sm"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>login" class="btn btn-outline btn-sm">Connexion</a>
        <a href="<?= BASE_URL ?>register" class="btn btn-gold btn-sm">S'inscrire</a>
      <?php endif; ?>
      <button class="hamburger" id="hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>
