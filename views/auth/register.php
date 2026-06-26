<?php $pageTitle = 'Inscription'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription — Immo HOME</title>
  <link rel="stylesheet" href="<?= STATIC_URL ?>css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card" style="max-width:500px;">
    <div class="auth-logo">
      <div style="font-size:2.5rem; margin-bottom:8px;">🏠</div>
      <div class="logo-text">Immo <span>HOME</span></div>
    </div>

    <h2 class="auth-title">Créer un compte</h2>

    <?php
      $msgs = [
        'champs_vides'    => 'Veuillez remplir tous les champs obligatoires.',
        'email_invalide'  => 'L\'adresse email est invalide.',
        'password_mismatch'=> 'Les mots de passe ne correspondent pas.',
        'password_court'  => 'Le mot de passe doit contenir au moins 8 caractères.',
        'role_invalide'   => 'Rôle invalide.',
        'email_existe'    => 'Cette adresse email est déjà utilisée.',
        'csrf'            => 'Erreur de sécurité. Réessayez.',
      ];
      if (!empty($_GET['erreur']) && isset($msgs[$_GET['erreur']])): ?>
        <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= $msgs[$_GET['erreur']] ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>register">
      <input type="hidden" name="csrf_token" value="<?= \Auth::csrfToken() ?>">

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
        <div class="form-group">
          <label class="form-label">Nom *</label>
          <input type="text" name="nom" class="form-control" placeholder="Sawadogo" required>
        </div>
        <div class="form-group">
          <label class="form-label">Prénom *</label>
          <input type="text" name="prenom" class="form-control" placeholder="Fatima" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" placeholder="votre@email.com" required>
      </div>

      <div class="form-group">
        <label class="form-label">Téléphone</label>
        <input type="tel" name="telephone" class="form-control" placeholder="+226 70 00 00 00">
      </div>

      <div class="form-group">
        <label class="form-label">Je suis *</label>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-top:6px;">
          <label style="display:flex;align-items:center;gap:8px;padding:14px;background:var(--black-card);border:1px solid rgba(201,168,76,0.2);border-radius:8px;cursor:pointer;" id="radioClient">
            <input type="radio" name="role" value="client" checked onchange="selectRole(this)">
            <div><i class="fa fa-user" style="color:var(--gold);"></i><br><strong style="font-size:13px;">Client</strong><br><span style="font-size:11px;color:var(--gray);">Cherche un bien</span></div>
          </label>
          <label style="display:flex;align-items:center;gap:8px;padding:14px;background:var(--black-card);border:1px solid rgba(201,168,76,0.2);border-radius:8px;cursor:pointer;" id="radioBailleur">
            <input type="radio" name="role" value="bailleur" onchange="selectRole(this)">
            <div><i class="fa fa-building" style="color:var(--gold);"></i><br><strong style="font-size:13px;">Bailleur</strong><br><span style="font-size:11px;color:var(--gray);">Publie des biens</span></div>
          </label>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Mot de passe * (min. 8 caractères)</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required minlength="8">
      </div>

      <div class="form-group">
        <label class="form-label">Confirmer le mot de passe *</label>
        <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
      </div>

      <button type="submit" class="btn btn-gold btn-full mt-2">
        <i class="fa fa-user-plus"></i> Créer mon compte
      </button>
    </form>

    <div class="auth-links">
      Déjà un compte ? <a href="<?= BASE_URL ?>login">Se connecter</a>
    </div>
    <div class="auth-links mt-2">
      <a href="<?= BASE_URL ?>" style="color:var(--gray);">← Retour à l'accueil</a>
    </div>
  </div>
</div>
</body>
</html>
