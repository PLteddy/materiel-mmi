<?php 
session_start();
if (!isset($_SESSION['user']['id'])) {
    header('Location: index.php');
    exit;
}

// Configuration de la connexion à la base de données
$servername = 'ijtebowbascolm.mysql.db';
$dbname = 'ijtebowbascolm';
$username = 'ijtebowbascolm';
$password = 'BascolMelina2024';

try {
  $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Récupérer les informations utilisateur à partir de la session
  $stmt = $pdo->prepare("SELECT username, email FROM Utilisateurs WHERE id = :id");
  $stmt->execute(['id' => $_SESSION['user']['id']]);
  $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$utilisateur) {
      die("Erreur : utilisateur introuvable.");
  }

  // Stocker les informations récupérées dans la session
  $_SESSION['username'] = $utilisateur['username'];
  $_SESSION['email'] = $utilisateur['email'];

  // Récupérer les commandes en cours
  $stmt = $pdo->prepare("
      SELECT r.id AS reservation_id, r.date_debut, r.date_fin, r.statut
      FROM Reservation r
      WHERE r.Utilisateurs_id = :id AND r.statut IN ('en cours', 'en attente')
  ");
  $stmt->execute(['id' => $_SESSION['user']['id']]);
  $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Récupérer l'historique
  $stmt = $pdo->prepare("
      SELECT h.reservation_id, h.prenom, h.statut, h.date_ajout
      FROM Historique h
      WHERE h.prenom = :prenom
  ");
  $stmt->execute(['prenom' => $_SESSION['prenom']]);
  $historique = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  die("Erreur de connexion : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation MMI</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
<header>
    <div class="logo">
        <a href="presentation.php"><img src="img/iut.png" alt="Logo IUT"></a>
    </div>
    <nav>
        <ul class="menu">
            <li class="dropdown">
                <a href="#">Vidéo</a>
                <ul class="submenu">
                    <li><a href="materiels.php?categorie=1">Caméras embarquées</a></li>
                    <li><a href="materiels.php?categorie=2">Caméras</a></li>
                    <li><a href="materiels.php?categorie=4">Moniteur Vidéo</a></li>
                    <li><a href="materiels.php?categorie=7">Objectifs Vidéo</a></li>
                    <li><a href="materiels.php?categorie=8">Appareil Photo</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="#">Son</a>
                <ul class="submenu">
                    <li><a href="materiels.php?categorie=9">Micros</a></li>
                    <li><a href="materiels.php?categorie=10">Enregistreurs son</a></li>
                    <li><a href="materiels.php?categorie=11">Perches</a></li>
                    <li><a href="materiels.php?categorie=12">Casques</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="#">Éclairages</a>
                <ul class="submenu">
                    <li><a href="materiels.php?categorie=13">Pack panneaux LED</a></li>
                    <li><a href="materiels.php?categorie=14">Pack mandarines</a></li>
                </ul>
            </li>
            <li><a href="materiels.php?categorie=3">Connectiques</a></li>
            <li class="dropdown">
                <a href="#">Cadrages</a>
                <ul class="submenu">
                    <li><a href="materiels.php?categorie=15">Trépieds</a></li>
                    <li><a href="materiels.php?categorie=16">Stabilisateurs</a></li>
                    <li><a href="materiels.php?categorie=17">Slider</a></li>
                </ul>
            </li>
            <li><a href="materiels.php?categorie=5">Ordinateurs</a></li>
            <li><a href="materiels.php?categorie=6">Studios</a></li>
        </ul>
    </nav>
    <div class="user-menu">
        
        <a href="panier.php" class="menu-item">
        <img src="img/panier.png" alt="Page principal" class="icone-menu">
            Panier
        </a>
        <a href="profil.php" class="menu-item">
            <img src="img/profil.png" alt="Profil" class="icone-menu">
            Profil
        </a>
    </div>
</header>


<section class="baniere-section">
    <img src="img/baniere.png" alt="Réservation matériel">
</section>

<div class="container_profil">
    <h2>Profil Utilisateur</h2>
    <p><strong>Prénom :</strong> <?= htmlspecialchars($_SESSION['username']) ?></p>
    <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
</div>

<div class="orders_profil">
    <div class="current-order">
        <h3>Commandes en cours :</h3>
        <?php if (empty($reservations)): ?>
            <p>Aucune commande en cours ou en attente.</p>
        <?php else: ?>
            <?php foreach ($reservations as $reservation): ?>
                <div class="order">
                    <p><strong>Date emprunt :</strong> <?= htmlspecialchars($reservation['date_debut']) ?></p>
                    <p><strong>Date rendu :</strong> <?= htmlspecialchars($reservation['date_fin']) ?></p>
                    <p><strong>Statut :</strong> <?= htmlspecialchars($reservation['statut']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="history">
    <h3>Historique :</h3>
    <?php if (empty($historique)): ?>
        <p>Aucun historique disponible.</p>
    <?php else: ?>
        <?php foreach ($historique as $entry): ?>
            <div class="commande">
                <p><strong>Utilisateur :</strong> <?= htmlspecialchars($entry['prenom']) ?></p>
                <p><strong>Date ajout :</strong> <?= htmlspecialchars($entry['date_ajout']) ?></p>
                <p><strong>Statut :</strong> <?= htmlspecialchars($entry['statut']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</div>
</body>
</html>
