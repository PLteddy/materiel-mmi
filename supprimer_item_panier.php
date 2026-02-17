<?php
session_start();

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    echo "Vous devez être connecté pour effectuer cette action.";
    exit;
}

if (isset($_GET['materiel_id'])) {
    $materielId = intval($_GET['materiel_id']);

    // Connexion à la base de données
    $servername = 'ijtebowbascolm.mysql.db';
    $dbname = 'ijtebowbascolm';
    $username = 'ijtebowbascolm';
    $password = 'BascolMelina2024';

    try {
        $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $utilisateurId = $_SESSION['user']['id'];

        // Supprime l'item du panier dans la base de données
        $stmt = $pdo->prepare("
            DELETE FROM Reservation 
            WHERE Utilisateurs_id = :utilisateur_id 
            AND Materiel_id = :materiel_id
        ");
        $stmt->execute([
            ':utilisateur_id' => $utilisateurId,
            ':materiel_id' => $materielId,
        ]);

        if ($stmt->rowCount() > 0) {
            echo "Item supprimé avec succès.";
        } else {
            echo "Aucun item correspondant trouvé.";
        }
    } catch (PDOException $e) {
        echo "Erreur lors de la suppression : " . $e->getMessage();
    }
} else {
    echo "Aucun item spécifié.";
}
?>
