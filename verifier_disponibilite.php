<?php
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

$materielId = $_GET['materiel_id'] ?? null;
$startDate = $_GET['start_date'] ?? null;

if ($materielId && $startDate) {
    $stmt = $pdo->prepare("
        SELECT MAX(date_fin) AS max_date 
        FROM Reservation 
        WHERE Materiel_id = :materiel_id 
        AND statut IN ('En attente', 'En cours') 
        AND :start_date <= date_fin
    ");
    $stmt->execute([
        ':materiel_id' => $materielId,
        ':start_date' => $startDate,
    ]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode(['min_date' => $row['max_date'] ?? null]);
}
?>
