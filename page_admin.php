<?php
$servername = 'ijtebowbascolm.mysql.db';
$dbname = 'ijtebowbascolm';
$username = 'ijtebowbascolm';
$password = 'BascolMelina2024';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Actions pour supprimer une réservation ou vider l'historique
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['delete_reservation'])) {
            $reservationId = $_POST['delete_reservation'];

            // Récupérer les informations de la réservation avant suppression
            $stmt = $pdo->prepare("
                SELECT r.id AS reservation_id, u.prenom, r.statut 
                FROM Reservation r
                INNER JOIN Utilisateurs u ON u.id = r.Utilisateurs_id
                WHERE r.id = ?
            ");
            $stmt->execute([$reservationId]);
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($reservation) {
                // Ajouter à l'historique avec toutes les informations pertinentes
                $stmt = $pdo->prepare("
                    INSERT INTO Historique (reservation_id, prenom, statut)
                    VALUES (:reservation_id, :prenom, :statut)
                ");
                $stmt->execute([
                    ':reservation_id' => $reservation['reservation_id'],
                    ':prenom' => $reservation['prenom'],
                    ':statut' => $reservation['statut']
                ]);

                // Supprimer la réservation
                $stmt = $pdo->prepare("DELETE FROM Reservation WHERE id = ?");
                $stmt->execute([$reservationId]);
            }
        } elseif (isset($_POST['clear_historique'])) {
            $pdo->exec("TRUNCATE TABLE Historique");
        }
    }

    // Récupérer les commandes passées
    $stmt = $pdo->prepare("
        SELECT u.prenom, r.id AS reservation_id 
        FROM Utilisateurs u 
        INNER JOIN Reservation r ON u.id = r.Utilisateurs_id 
        WHERE r.statut IN ('en cours', 'en attente')
    ");
    $stmt->execute();
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Modifier le statut d'une commande
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['update_status'])) {
            $reservationId = $_POST['reservation_id'];
            $newStatus = $_POST['status'];

            $stmt = $pdo->prepare("UPDATE Reservation SET statut = ? WHERE id = ?");
            $stmt->execute([$newStatus, $reservationId]);
        }
    }

    // Récupérer les commandes en cours
    $stmt = $pdo->prepare("
    SELECT 
        r.id AS reservation_id, 
        u.prenom, 
        m.nom AS materiel, 
        r.statut, 
        r.date_debut, 
        r.date_fin
    FROM Reservation r
    INNER JOIN Utilisateurs u ON u.id = r.Utilisateurs_id
    INNER JOIN Materiel m ON m.id = r.Materiel_id
    WHERE r.statut IN ('en attente', 'en cours')
");
$stmt->execute();
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

//historique
$stmt = $pdo->prepare("
    SELECT 
        r.id AS reservation_id, 
        u.prenom, 
        m.nom AS materiel, 
        r.statut, 
        r.date_debut, 
        r.date_fin
    FROM Reservation r
    INNER JOIN Utilisateurs u ON u.id = r.Utilisateurs_id
    INNER JOIN Materiel m ON m.id = r.Materiel_id
    WHERE r.statut IN ('terminée', 'annulée')
");
$stmt->execute();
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
    <title>Page admin</title>
    <link rel="stylesheet" href="page_admin.css">
</head>

<body>
<header>
    <!-- Inclure le header -->
    <div class="logo">
      <a href="presentation.html"><img src="img/iut.png" alt="Logo IUT"></a>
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
        <li class="dropdown">
        <li><a href="materiels.php?categorie=3">Connectiques</a>
        </li>
        <li class="dropdown">
        <li><a href="#">Cadrages</a>
          <ul class="submenu">
          <li><a href="materiels.php?categorie=15">Trépieds</a></li>
          <li><a href="materiels.php?categorie=16">Stabilisateurs</a></li>
          <li><a href="materiels.php?categorie=17">Slider</a></li>
          </ul>
        </li>
        <li class="dropdown">
        <li><a href="materiels.php?categorie=5">Ordinateurs</a>
        </li>
        <li class="dropdown">
        <li><a href="materiels.php?categorie=6">Studios</a>
        </li>
      </ul>

    </nav>
    <div class="user-menu">
    <a href="gestion_materiel.php" class="menu-item">
    <img src="img/panier.png" alt="Gestion matériel" class="icone-menu">
    Matériel
</a>
<a href="inventaire.php" class="menu-item">
    <img src="img/profil.png" alt="Inventaire" class="icone-menu">
    Inventaire
</a>
</div>
</header>
    <div class="baniere-section">
      <img src="img/baniere.jpg" alt="Réservation matériel">
    </div>

    <!-- Contenu principal -->
    <div class="container">
        <!-- Colonne Admin -->
        <div class="column admin">
            <h2>Admin</h2>
        </div>

        <!-- Colonne Commandes Passées -->
        <div class="admin-panel">
    <h2>Gestion des Commandes</h2>
    <div class="column commandes">
        <h3>Commandes en cours :</h3>
        <?php foreach ($reservations as $reservation): ?>
            <div class="commande">
                <p><strong>Utilisateur :</strong> <?= htmlspecialchars($reservation['prenom']) ?></p>
                <p><strong> Matériel : </strong> <?= htmlspecialchars($reservation['materiel']) ?></p>
                <p><strong>Date rendu :</strong> <?= htmlspecialchars($reservation['date_fin']) ?></p>
                <p><strong>Statut actuel :</strong> <?= htmlspecialchars($reservation['statut']) ?></p>
                <form method="post">
                    <input type="hidden" name="reservation_id" value="<?= $reservation['reservation_id'] ?>">
                    <select name="status">
                        <option value="en attente">En attente</option>
                        <option value="en cours">En cours</option>
                        <option value="terminée">Terminée</option>
                        <option value="annulée">Annulée</option>
                    </select>
                    <button type="submit" name="update_status">Mettre à jour</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <h3>Historique :</h3>
    <?php foreach ($historique as $entry): ?>
        <div class="commande">
            <p><strong>Utilisateur :</strong> <?= htmlspecialchars($entry['prenom']) ?></p>
            <p><strong> Matériel : </strong> <?= htmlspecialchars($reservation['materiel']) ?></p>
            <p><strong>Date rendu :</strong> <?= htmlspecialchars($entry['date_fin']) ?></p>
            <p><strong>Statut :</strong> <?= htmlspecialchars($entry['statut']) ?></p>
        </div>
    <?php endforeach; ?>
</div>
        <!-- Colonne Historique -->
        <div class="column historique">
            <h2>Historique des Commandes :</h2>
            <?php foreach ($historique as $entry): ?>
                <div class="commande">
                    <span class="prenom"><?= htmlspecialchars($entry['prenom']) ?></span>
                    <span class="statut"><?= htmlspecialchars($entry['statut']) ?></span>
                    <span class="date"><?= htmlspecialchars($entry['date_ajout']) ?></span>
                </div>
            <?php endforeach; ?>
            <form method="post" style="margin-top: 20px;">
                <button type="submit" name="clear_historique" class="clear-historique">Vider l'historique</button>
            </form>
        </div>
    </div>
</body>

</html>
