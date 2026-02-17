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

// Vérifier si un ID de matériel est passé en paramètre
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Matériel non spécifié.");
}
$materielId = (int) $_GET['id'];

// Récupérer les détails du matériel
$stmt = $pdo->prepare("
    SELECT m.*, c.categorie 
    FROM Materiel m
    INNER JOIN Categorie c ON m.Categorie_id = c.id
    WHERE m.id = :materiel_id
");
$stmt->bindParam(':materiel_id', $materielId, PDO::PARAM_INT);
$stmt->execute();
$materiel = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$materiel) {
    die("Matériel introuvable.");
}
// Afficher un message si redirigé depuis reserver.php
if (isset($_GET['status']) && isset($_GET['message'])) {
    $status = htmlspecialchars($_GET['status']);
    $message = htmlspecialchars($_GET['message']);
    echo "<div class='alert alert-$status'>$message</div>";
}

// Récupérer les dates réservées
$stmt = $pdo->prepare("
    SELECT date_debut, date_fin 
    FROM Reservation 
    WHERE Materiel_id = :materiel_id
");
$stmt->execute([':materiel_id' => $materielId]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Générer une liste de dates indisponibles
$unavailableDates = [];
foreach ($reservations as $reservation) {
    $start = new DateTime($reservation['date_debut']);
    $end = new DateTime($reservation['date_fin']);
    while ($start <= $end) {
        $unavailableDates[] = $start->format('Y-m-d');
        $start->modify('+1 day');
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - <?= htmlspecialchars($materiel['nom']); ?></title>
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

<h1><?= htmlspecialchars($materiel['nom']); ?></h1>

<section class="body-section">
    <div class="encadre">
        <img class="image" src="<?= htmlspecialchars($materiel['photos']); ?>" alt="<?= htmlspecialchars($materiel['nom']); ?>">
        <h2 class="titre"><?= htmlspecialchars($materiel['nom']); ?></h2>
        <p class="description"><?= htmlspecialchars($materiel['description']); ?></p>
    </div>
</section>

<section class="reservation-section">
    <h2>Réserver ce matériel</h2>
    <form action="reserver.php" method="POST">
        <input type="hidden" name="materiel_id" value="<?= htmlspecialchars($materiel['id']); ?>">
        <label>Date de réservation :</label>
        <input type="date" name="start_date" required>
        <button type="submit">Réserver</button>
    </form>
</section>


<script>
    const unavailableDates = <?= json_encode($unavailableDates); ?>;
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.addEventListener('change', function () {
            const currentDate = this.value;
            if (unavailableDates.includes(currentDate)) {
                alert("Cette date est déjà réservée !");
                this.value = "";
            }
        });
    });
</script>

</body>
</html>
