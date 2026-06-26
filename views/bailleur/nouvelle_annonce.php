<?php
$pageTitle = 'Nouvelle annonce';
require_once dirname(__DIR__, 2) . '/views/shared/header.php';
?>
<div class="dashboard-layout">
  <?php require_once dirname(__DIR__, 2) . '/views/shared/sidebar.php'; ?>
  <main class="dashboard-main">
    <div style="margin-bottom:28px;">
      <h1 style="font-family:var(--font-display); font-size:1.8rem;">Nouvelle <span style="color:var(--gold);">annonce</span></h1>
      <p style="color:var(--gray);">Votre annonce sera publiée après validation par un agent.</p>
    </div>

    <?php if (!empty($error)): ?>
      <?php $errs = ['champs_vides'=>'Remplissez tous les champs obligatoires.','csrf'=>'Erreur de sécurité.']; ?>
      <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= $errs[$error] ?? 'Erreur.' ?></div>
    <?php endif; ?>

    <div style="max-width:680px;">
      <form method="POST" action="<?= BASE_URL ?>bailleur/creer-annonce" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

        <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:28px; margin-bottom:20px;">
          <h3 style="color:var(--gold-light); margin-bottom:20px; font-family:var(--font-display);">ℹ️ Informations générales</h3>

          <div class="form-group">
            <label class="form-label">Titre de l'annonce *</label>
            <input type="text" name="titre" class="form-control" placeholder="Ex: Villa moderne à Ouaga 2000" required>
          </div>

          <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
              <label class="form-label">Type de bien *</label>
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
            <label class="form-label">Usage(s) possible(s) *</label>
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
            <input type="text" name="zone_geographique" class="form-control" placeholder="Ex: Ouaga 2000, Secteur 15, Pissy..." required>
          </div>

          <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
              <label class="form-label">Superficie (m²)</label>
              <input type="number" name="superficie" class="form-control" placeholder="Ex: 350" min="0" step="0.01">
            </div>
            <div class="form-group">
              <label class="form-label">Prix (FCFA) *</label>
              <input type="number" name="prix" class="form-control" placeholder="Ex: 150000" min="0" step="1" required>
            </div>
          </div>
        </div>

        <div style="background:var(--black-card); border:1px solid rgba(201,168,76,0.1); border-radius:var(--radius-lg); padding:28px; margin-bottom:20px;">
          <h3 style="color:var(--gold-light); margin-bottom:20px; font-family:var(--font-display);">📝 Description & Photos</h3>

          <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="5" placeholder="Décrivez votre bien : équipements, état, avantages..."></textarea>
          </div>

          <div class="form-group">
            <label class="form-label">Photos (au moins une requise)</label>
            <input type="file" name="photos[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
            <small style="color:var(--gray); font-size:12px;">Formats: JPG, PNG, WEBP. La première photo sera la photo principale.</small>
          </div>
        </div>

        <div style="display:flex; gap:12px;">
          <button type="submit" class="btn btn-gold btn-lg"><i class="fa fa-paper-plane"></i> Soumettre l'annonce</button>
          <a href="<?= BASE_URL ?>bailleur/dashboard" class="btn btn-outline btn-lg">Annuler</a>
        </div>
      </form>
    </div>
  </main>
</div>
<?php require_once dirname(__DIR__, 2) . '/views/shared/footer.php'; ?>
