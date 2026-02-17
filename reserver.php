<?php
session_start();

if (!isset($_SESSION['user']['id'])) {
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
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $startDate = $_POST['start_date'] ?? null;
    $materielId = $_POST['materiel_id'] ?? null;
    $utilisateurId = $_SESSION['user']['id'];

    // Vérification que la date de réservation est fournie
    if (!$startDate) {
        header("Location: materiel_detail.php?id=$materielId&status=error&message=La%20date%20de%20reservation%20est%20requise.");
        exit;
    }

    if ($materielId) {
        // Vérifier si le matériel est déjà réservé pour cette date par cet utilisateur
        $stmt = $pdo->prepare("
            SELECT COUNT(*) AS total
            FROM Reservation
            WHERE Materiel_id = :materiel_id
            AND Utilisateurs_id = :utilisateur_id
            AND statut IN ('En attente', 'En cours')
            AND :start_date BETWEEN date_debut AND date_fin
        ");
        $stmt->execute([
            ':materiel_id' => $materielId,
            ':utilisateur_id' => $utilisateurId,
            ':start_date' => $startDate,
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result['total'] > 0) {
            // Matériel déjà réservé par cet utilisateur
            header("Location: materiel_detail.php?id=$materielId&status=error&message=Vous%20avez%20deja%20reserve%20ce%20materiel%20pour%20cette%20date.");
        } else {
            // Ajouter la réservation dans la table (non pas dans $_SESSION directement)
            $insert = $pdo->prepare("
                INSERT INTO Reservation (Utilisateurs_id, Materiel_id, date_debut, date_fin, statut)
                VALUES (:utilisateur_id, :materiel_id, :start_date, :start_date, 'En attente')
            ");
            $insert->execute([
                ':utilisateur_id' => $utilisateurId,
                ':materiel_id' => $materielId,
                ':start_date' => $startDate,
            ]);
            header("Location: materiel_detail.php?id=$materielId&status=success&message=Reservation%20reussie.");
        }
    } else {
        header("Location: materiel_detail.php?id=$materielId&status=error&message=Champs%20incomplets.");
    }
    exit;
}
?>