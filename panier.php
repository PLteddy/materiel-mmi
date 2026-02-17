<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

// Connexion à la base de données
    $servername = 'ijtebowbascolm.mysql.db';
    $dbname = 'ijtebowbascolm';
    $username = 'ijtebowbascolm';
    $password = 'BascolMelina2024';

    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
        $utilisateurId = $_SESSION['user']['id'];
        $stmt = $pdo->prepare("
            SELECT r.*, m.nom, m.photos 
            FROM Reservation r
            INNER JOIN Materiel m ON r.Materiel_id = m.id
            WHERE r.Utilisateurs_id = :utilisateur_id
            AND r.statut IN ('En attente', 'En cours')
        ");
        $stmt->execute([':utilisateur_id' => $utilisateurId]);
        $panier = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
?>    
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier</title>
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
<div class="baniere-section">
    <img src="img/baniere.png" alt="Bannière">
</div>

<div class="panier-container">
    <h2>Mon Panier</h2>
    <?php if (empty($panier)): ?>
    <p>Votre panier est vide.</p>
<?php else: ?>
    <?php foreach ($panier as $item): ?>
        <div class="panier-item">
            <img class="image" src="<?= htmlspecialchars($materiel['photos']); ?>" alt="<?= htmlspecialchars($materiel['nom']); ?>">
            <div class="item-details">
                <h3><?= htmlspecialchars($item['nom']) ?></h3>
                <p>Date de début : <strong><?= htmlspecialchars($item['date_debut']) ?></strong></p>
                <p>Date de fin : <strong><?= htmlspecialchars($item['date_fin']) ?></strong></p>
                <button onclick="supprimerItem(<?= $item['Materiel_id'] ?>)">❌ Supprimer</button>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<script>
function supprimerItem(materielId) {
    fetch('supprimer_item_panier.php?materiel_id=' + materielId, { method: 'GET' })
        .then(response => response.text())
        .then(data => {
            alert(data);
            location.reload();
        });
}

function validerCommande() {
    fetch('valider_commande.php', { method: 'POST' })
        .then(response => response.text())
        .then(data => {
            alert(data);
            location.reload();
        });
}
</script>
</body>
</html>
