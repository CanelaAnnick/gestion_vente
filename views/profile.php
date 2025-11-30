<?php
$user = $user ?? ['full_name' => '', 'email' => ''];
?>
<h2 class="mb-4">Profil utilisateur</h2>

<?php if (!empty($_GET['saved'])): ?>
  <div class="alert alert-success">Profil mis à jour avec succès.</div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" action="index.php?view=profile&action=update" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nom complet</label>
    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" class="form-control" required>
  </div>
  <div class="col-md-12">
    <button type="submit" class="btn btn-success">Mettre à jour le profil</button>
  </div>
</form>

