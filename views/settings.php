<?php $pm = $settings['payment_methods'] ?? []; ?>
<h2 class="mb-4">Paramètres</h2>

<form method="post" action="index.php?view=settings&action=update" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nom de l'organisation</label>
    <input type="text" name="organization_name" value="<?= htmlspecialchars($settings['organization_name']) ?>" class="form-control">
  </div>
  <div class="col-md-6">
    <label class="form-label">Configuration e-mail (SMTP)</label>
    <input type="text" name="email_config" value="<?= htmlspecialchars($settings['email_config']) ?>" class="form-control">
  </div>
  <div class="col-md-6">
    <label class="form-label">Thème</label>
    <select name="theme" class="form-control">
      <option value="clair" <?= $settings['theme']==='clair'?'selected':'' ?>>Clair</option>
      <option value="sombre" <?= $settings['theme']==='sombre'?'selected':'' ?>>Sombre</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Méthodes de paiement</label>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="payment_methods[]" value="cash" <?= in_array('cash',$pm)?'checked':''; ?>>
      <label class="form-check-label">Espèces</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="payment_methods[]" value="card" <?= in_array('card',$pm)?'checked':''; ?>>
      <label class="form-check-label">Carte</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="payment_methods[]" value="cheque" <?= in_array('cheque',$pm)?'checked':''; ?>>
      <label class="form-check-label">Chèque</label>
    </div>
  </div>
  <div class="col-md-12">
    <button type="submit" class="btn btn-primary">Enregistrer les paramètres</button>
  </div>
</form>


