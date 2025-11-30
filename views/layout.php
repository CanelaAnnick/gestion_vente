<?php
require_once __DIR__ . '/../models/User.php';
$currentUser = User::get();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>SalesPro - Gestion de vente</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .sidebar { height: 100vh; background-color: #343a40; color: white; padding-top: 20px; position: fixed; left:0; top:0; width: 240px; }
    .sidebar a { color: white; text-decoration: none; display: block; padding: 10px 20px; }
    .sidebar a:hover { background-color: #495057; }
    .main { margin-left: 240px; }
    .topbar { background-color: white; padding: 10px 20px; border-bottom: 1px solid #dee2e6; }
  </style>
</head>
<body>
  <div class="sidebar">
    <h4 class="text-center mb-4">SalesPro</h4>
    <a href="index.php?view=dashboard"><i class="bi bi-speedometer2"></i> Tableau de bord</a>
    <a href="index.php?view=products"><i class="bi bi-box-seam"></i> Produits</a>
    <a href="index.php?view=customers"><i class="bi bi-people"></i> Clients</a>
    <a href="index.php?view=orders"><i class="bi bi-cart"></i> Commandes</a>
  </div>

  <div class="main">
    <div class="topbar d-flex justify-content-between align-items-center">
      <form method="get" action="index.php" class="d-flex w-50">
    <input type="hidden" name="view" value="search">
    <input type="text" name="q" class="form-control me-2" placeholder="Rechercher..." required>
    <button class="btn btn-outline-primary" type="submit">Rechercher</button>
    </form>


      <a href="index.php?view=profile" class="text-decoration-none text-dark">
  <i class="bi bi-person-circle"></i> <?= htmlspecialchars($currentUser['full_name']) ?>
</a>


    </div>
    <div class="p-4">
      <?php if (isset($viewFile) && file_exists($viewFile)) { include $viewFile; } else { echo '<div class="alert alert-danger">Vue introuvable.</div>'; } ?>
    </div>
  </div>
</body>
</html>
