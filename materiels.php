<?php
session_start();
if (!isset($_SESSION['user']['id'])) {
    header('Location: index.php');
    exit;
}

// Si l'utilisateur est connecté
$user = $_SESSION['user'];
// Connexion à la base de données
$servername = 'ijtebowbascolm.mysql.db';
$dbname = 'ijtebowbascolm';
$username = 'ijtebowbascolm';
$password = 'BascolMelina2024';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérifier si une catégorie est spécifiée dans l'URL
if (isset($_GET['categorie'])) {
    $categorie_id = (int) $_GET['categorie']; // S'assurer que c'est un entier
} else {
    die("Aucune catégorie spécifiée.");
}

// Récupérer les matériels de la catégorie sélectionnée
$query = "
    SELECT m.*, c.categorie 
    FROM Materiel m 
    INNER JOIN Categorie c ON m.Categorie_id = c.id 
    WHERE c.id = :categorie_id
";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':categorie_id', $categorie_id, PDO::PARAM_INT);
$stmt->execute();
$materiels = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation MMI - <?= htmlspecialchars($materiels[0]['categorie'] ?? 'Inconnu'); ?></title>
    <link rel="stylesheet" href="test.css">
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
<h1><?= htmlspecialchars($materiels[0]['categorie'] ?? 'Aucune catégorie trouvée'); ?></h1>

<section class="body-section">
    <?php if (count($materiels) > 0): ?>
        <?php foreach ($materiels as $materiel): ?>
        <div class="encadre">
            <img class="image" src="<?= htmlspecialchars($materiel['photos']); ?>" alt="<?= htmlspecialchars($materiel['nom']); ?>">
            <h2 class="titre"><?= htmlspecialchars($materiel['nom']); ?></h2>
            <p class="description"><?= htmlspecialchars($materiel['description']); ?></p>
            <div class="suite-div">
            <a class="voir" href="materiel_detail.php?id=<?= htmlspecialchars($materiel['id']); ?>">Voir plus</a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Aucun matériel trouvé dans cette catégorie.</p>
    <?php endif; ?>
</section>


</body>
</html>
