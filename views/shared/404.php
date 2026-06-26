<?php $pageTitle = 'Page introuvable'; require_once __DIR__ . '/header.php'; ?>
<div style="min-height:60vh; display:flex; align-items:center; justify-content:center; text-align:center; padding:40px;">
  <div>
    <div style="font-size:6rem; font-family:var(--font-display); color:rgba(201,168,76,0.2); line-height:1;">404</div>
    <h2 style="font-family:var(--font-display); font-size:1.8rem; margin-bottom:12px;">Page introuvable</h2>
    <p style="color:var(--gray); margin-bottom:28px;">La page que vous cherchez n'existe pas ou a été déplacée.</p>
    <a href="<?= BASE_URL ?>" class="btn btn-gold btn-lg"><i class="fa fa-home"></i> Retour à l'accueil</a>
  </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
