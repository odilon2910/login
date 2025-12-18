<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: index.html");
    exit;
}
$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container mt-5">
  <div class="card shadow animate-card">
    <div class="card-header text-center" style="background-color:#A0522D; color:#FFFFFF;">
      <h2>Bienvenue <?= $prenom ?> <?= $nom ?></h2>
    </div>
    <div class="card-body" style="background-color:#F5F5DC;">
      <p>Vous êtes connecté à votre compte.</p>
      <a href="logout.php" class="btn btn-custom animate-btn">Déconnexion</a>
    </div>
  </div>
</div>

</body>
</html>
