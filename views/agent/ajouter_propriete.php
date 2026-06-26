<?php
$pageTitle = 'Ajouter une propriété';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Ajouter une <span style="color:var(--gold);">propriété</span></h1>
      <p style="color:var(--gray);">En tant qu'agent, votre annonce est publiée directement sans validation.</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Remplissez tous les champs obligatoires.</div>
    <?php endif; ?>

    <div style="max-width:680px;">
      <form method="POST" action="<?= BASE_URL ?>agent/creer-propriete" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

        <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:28px; margin-bottom:20px;">
          <h3 style="color:var(--gold-light); margin-bottom:20px; font-family:var(--font-display);">ℹ️ Informations générales</h3>
          <div class="form-group">
            <label class="form-label">Titre *</label>
            <input type="text" name="titre" class="form-control" placeholder="Ex: Villa moderne secteur 30" required>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
              <label class="form-label">Type *</label>
              <select name="type" class="form-control" required>
                <option value="">-- Choisir --</option>
                <?php foreach (['terrain','batiment','appartement','villa','commerce','bureau'] as $t): ?>
                  <option value="<?= $t ?>"><?= ucfirst($t) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Option *</label>
              <select name="option_bien" class="form-control" required>
                <option value="">-- Choisir --</option>
                <option value="location">Location</option>
                <option value="vente">Vente</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Usage(s) *</label>
            <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:8px;">
              <?php foreach (['residence'=>'🏡 Résidence','bureau'=>'🏢 Bureau','commerce'=>'🏪 Commerce','agriculture'=>'🌾 Agriculture'] as $val => $label): ?>
                <label class="form-check" style="background:rgba(255,255,255,0.03); border:1px solid rgba(201,168,76,0.15); border-radius:8px; padding:10px; cursor:pointer;">
                  <input type="checkbox" name="usage_bien[]" value="<?= $val ?>"> <?= $label ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:28px; margin-bottom:20px;">
          <h3 style="color:var(--gold-light); margin-bottom:20px; font-family:var(--font-display);">📍 Localisation & Prix</h3>
          <div class="form-group">
            <label class="form-label">Zone géographique *</label>
            <input type="text" name="zone_geographique" class="form-control" placeholder="Ex: Ouaga 2000, Secteur 15..." required>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
              <label class="form-label">Superficie (m²)</label>
              <input type="number" name="superficie" class="form-control" step="0.01" min="0">
            </div>
            <div class="form-group">
              <label class="form-label">Prix (FCFA) *</label>
              <input type="number" name="prix" class="form-control" min="0" required>
            </div>
          </div>
        </div>

        <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:28px; margin-bottom:20px;">
          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Photos</label>
            <input type="file" name="photos[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
          </div>
        </div>

        <div style="display:flex; gap:12px;">
          <button type="submit" class="btn btn-gold btn-lg"><i class="fa fa-plus"></i> Publier la propriété</button>
          <a href="<?= BASE_URL ?>agent/dashboard" class="btn btn-outline btn-lg">Annuler</a>
        </div>
      </form>
    </div>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
