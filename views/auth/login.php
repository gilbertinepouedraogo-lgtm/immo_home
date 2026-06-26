<?php $pageTitle = 'Connexion'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — Immo HOME</title>
  <link rel="stylesheet" href="<?= STATIC_URL ?>css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div style="font-size:2.5rem; margin-bottom:8px;">🏠</div>
      <div class="logo-text">Immo <span>HOME</span></div>
      <p style="color:var(--gray); font-size:13px; margin-top:4px;">Plateforme immobilière du Burkina Faso</p>
    </div>

    <h2 class="auth-title">Connexion</h2>

    <?php
      $msgs = [
        'identifiants'   => 'Email ou mot de passe incorrect.',
        'champs_vides'   => 'Veuillez remplir tous les champs.',
        'compte_inactif' => 'Votre compte est suspendu. Contactez l\'administration.',
        'csrf'           => 'Erreur de sécurité. Réessayez.',
      ];
      if (!empty($_GET['erreur']) && isset($msgs[$_GET['erreur']])): ?>
        <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= $msgs[$_GET['erreur']] ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>login">
      <input type="hidden" name="csrf_token" value="<?= \Auth::csrfToken() ?>">

      <div class="form-group">
        <label class="form-label"><i class="fa fa-envelope"></i> Adresse email</label>
        <input type="email" name="email" class="form-control" placeholder="votre@email.com" required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label"><i class="fa fa-lock"></i> Mot de passe</label>
        <div style="position:relative;">
          <input type="password" name="password" id="pwdField" class="form-control" placeholder="••••••••" required>
          <button type="button" onclick="togglePwd()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray);cursor:pointer;">
            <i class="fa fa-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-gold btn-full mt-2">
        <i class="fa fa-sign-in-alt"></i> Se connecter
      </button>
    </form>

    <div class="auth-links">
      Pas de compte ? <a href="<?= BASE_URL ?>register">S'inscrire gratuitement</a>
    </div>

    <div style="margin-top:20px; padding:14px; background:rgba(201,168,76,0.05); border:1px solid rgba(201,168,76,0.15); border-radius:8px; font-size:12px; color:var(--gray);">
      <strong style="color:var(--gold);">Comptes de démo :</strong><br>
      Manager: manager@immohome.bf | Agent: agent@immohome.bf<br>
      Client: client@immohome.bf | Bailleur: bailleur@immohome.bf<br>
      <em>Mot de passe : password</em>
    </div>
  </div>
</div>
<script>
function togglePwd(){
  const f=document.getElementById('pwdField'), i=document.getElementById('eyeIcon');
  f.type = f.type==='password'?'text':'password';
  i.className = f.type==='password'?'fa fa-eye':'fa fa-eye-slash';
}
</script>
</body>
</html>
