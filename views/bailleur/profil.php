<?php
$pageTitle = 'Mon profil';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Mon <span style="color:var(--gold);">profil</span></h1>
    </div>

    <?php if (!empty($succes)): ?>
      <div class="alert alert-success"><i class="fa fa-check-circle"></i> Profil mis à jour avec succès !</div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Une erreur est survenue.</div>
    <?php endif; ?>

    <div style="max-width:500px;">
      <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.15); border-radius:var(--radius-lg); padding:32px;">
        <div style="display:flex; align-items:center; gap:16px; margin-bottom:28px;">
          <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;color:var(--black);">
            <?= strtoupper(substr($user['prenom'], 0, 1)) ?><?= strtoupper(substr($user['nom'], 0, 1)) ?>
          </div>
          <div>
            <div style="font-family:var(--font-display); font-size:1.2rem;"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></div>
            <div style="color:var(--gold); font-size:13px; text-transform:capitalize;"><i class="fa fa-user"></i> <?= $user['role'] ?></div>
          </div>
        </div>

        <form method="POST" action="<?= BASE_URL ?>bailleur/profil/update">
          <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

          <div class="form-group">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($user['nom']) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($user['prenom']) ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="opacity:0.5;">
            <small style="color:var(--gray); font-size:12px;">L'email ne peut pas être modifié.</small>
          </div>
          <div class="form-group">
            <label class="form-label">Téléphone</label>
            <input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($user['telephone'] ?? '') ?>">
          </div>
          <button type="submit" class="btn btn-gold"><i class="fa fa-save"></i> Enregistrer</button>
        </form>
      </div>
    </div>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
