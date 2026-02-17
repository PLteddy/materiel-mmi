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

    $utilisateurId = $_SESSION['user']['id'];

    // Récupérer les réservations en cours pour cet utilisateur
    $stmt = $pdo->prepare("
        SELECT r.*
        FROM Reservation r
        WHERE r.Utilisateurs_id = :utilisateur_id
        AND r.statut = 'En attente'
    ");
    $stmt->execute([':utilisateur_id' => $utilisateurId]);
    $panier = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($panier)) {
        echo "Votre panier est vide.";
        exit;
    }

    // Mettre à jour le statut des réservations pour valider la commande
    $stmt = $pdo->prepare("
        UPDATE Reservation
        SET statut = 'Validé'
        WHERE Utilisateurs_id = :utilisateur_id
        AND statut = 'En attente'
    ");
    $stmt->execute([':utilisateur_id' => $utilisateurId]);

    echo "Commande validée avec succès.";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
