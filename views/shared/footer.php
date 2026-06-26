<?php // views/shared/footer.php ?>
<footer class="footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <div class="logo-text">Immo <span>HOME</span></div>
      <p>La plateforme immobilière de référence au Burkina Faso. Trouvez votre bien idéal ou publiez votre annonce en toute simplicité.</p>
    </div>
    <div>
      <h4>Navigation</h4>
      <ul>
        <li><a href="<?= BASE_URL ?>">Accueil</a></li>
        <li><a href="<?= BASE_URL ?>?option=location">Location</a></li>
        <li><a href="<?= BASE_URL ?>?option=vente">Vente</a></li>
        <li><a href="<?= BASE_URL ?>register">S'inscrire</a></li>
      </ul>
    </div>
    <div>
      <h4>Contact</h4>
      <ul>
        <li><a href="#"><i class="fa fa-map-marker-alt"></i> Ouagadougou, BF</a></li>
        <li><a href="tel:+22600000000"><i class="fa fa-phone"></i> +226 00 00 00 00</a></li>
        <li><a href="mailto:contact@immohome.bf"><i class="fa fa-envelope"></i> contact@immohome.bf</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© <?= date('Y') ?> Immo HOME — Université Aube Nouvelle, ISIG HIGH TEC L2 IT</span>
    <span>Tous droits réservés</span>
  </div>
</footer>

<script src="<?= STATIC_URL ?>js/app.js"></script>
</body>
</html>
