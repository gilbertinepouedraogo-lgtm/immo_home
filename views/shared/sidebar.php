<?php
// views/shared/sidebar.php
require_once dirname(__DIR__, 2) . '/core/Auth.php';
$role = Auth::role();
?>
<aside class="sidebar" id="sidebar">
  <?php if ($role === 'client'): ?>
    <div class="sidebar-section">
      <div class="sidebar-label">Client</div>
      <a href="<?= BASE_URL ?>client/dashboard" class="<?= strpos($_SERVER['REQUEST_URI'],'dashboard')!==false?'active':'' ?>">
        <span class="icon"><i class="fa fa-th-large"></i></span> Tableau de bord
      </a>
      <a href="<?= BASE_URL ?>client/favoris" class="<?= strpos($_SERVER['REQUEST_URI'],'favoris')!==false?'active':'' ?>">
        <span class="icon"><i class="fa fa-heart"></i></span> Mes favoris
      </a>
      <a href="<?= BASE_URL ?>client/visites" class="<?= strpos($_SERVER['REQUEST_URI'],'visites')!==false?'active':'' ?>">
        <span class="icon"><i class="fa fa-calendar-check"></i></span> Mes visites
      </a>
      <a href="<?= BASE_URL ?>client/profil" class="<?= strpos($_SERVER['REQUEST_URI'],'profil')!==false?'active':'' ?>">
        <span class="icon"><i class="fa fa-user"></i></span> Mon profil
      </a>
    </div>

  <?php elseif ($role === 'bailleur'): ?>
    <div class="sidebar-section">
      <div class="sidebar-label">Bailleur</div>
      <a href="<?= BASE_URL ?>bailleur/dashboard"><span class="icon"><i class="fa fa-th-large"></i></span> Tableau de bord</a>
      <a href="<?= BASE_URL ?>bailleur/annonces"><span class="icon"><i class="fa fa-list"></i></span> Mes annonces</a>
      <a href="<?= BASE_URL ?>bailleur/nouvelle-annonce"><span class="icon"><i class="fa fa-plus-circle"></i></span> Nouvelle annonce</a>
      <a href="<?= BASE_URL ?>bailleur/profil"><span class="icon"><i class="fa fa-user"></i></span> Mon profil</a>
    </div>

  <?php elseif ($role === 'agent'): ?>
    <div class="sidebar-section">
      <div class="sidebar-label">Agent</div>
      <a href="<?= BASE_URL ?>agent/dashboard"><span class="icon"><i class="fa fa-th-large"></i></span> Tableau de bord</a>
      <a href="<?= BASE_URL ?>agent/annonces"><span class="icon"><i class="fa fa-building"></i></span> Annonces</a>
      <a href="<?= BASE_URL ?>agent/visites"><span class="icon"><i class="fa fa-calendar"></i></span> Visites</a>
      <a href="<?= BASE_URL ?>agent/clients"><span class="icon"><i class="fa fa-users"></i></span> Mes clients</a>
      <a href="<?= BASE_URL ?>agent/ajouter-propriete"><span class="icon"><i class="fa fa-plus"></i></span> Ajouter propriété</a>
    </div>

  <?php elseif ($role === 'manager'): ?>
    <div class="sidebar-section">
      <div class="sidebar-label">Manager</div>
      <a href="<?= BASE_URL ?>manager/dashboard"><span class="icon"><i class="fa fa-chart-bar"></i></span> Tableau de bord</a>
      <a href="<?= BASE_URL ?>manager/utilisateurs"><span class="icon"><i class="fa fa-users"></i></span> Utilisateurs</a>
      <a href="<?= BASE_URL ?>manager/affectations"><span class="icon"><i class="fa fa-link"></i></span> Affectations</a>
      <a href="<?= BASE_URL ?>manager/annonces"><span class="icon"><i class="fa fa-building"></i></span> Annonces</a>
    </div>
  <?php endif; ?>

  <div class="sidebar-section" style="margin-top:auto; padding-top:20px; border-top:1px solid rgba(201,168,76,0.1);">
    <a href="<?= BASE_URL ?>"><span class="icon"><i class="fa fa-globe"></i></span> Site public</a>
    <a href="<?= BASE_URL ?>logout"><span class="icon"><i class="fa fa-sign-out-alt"></i></span> Déconnexion</a>
  </div>
</aside>
