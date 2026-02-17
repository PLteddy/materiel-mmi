<?php
session_start();

// Configuration de la base de données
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

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputUsername = $_POST['username'] ?? '';
    $inputPassword = $_POST['password'] ?? '';


    // Vérification pour l'utilisateur admin
    if ($inputUsername === 'admin' && $inputPassword === 'MMIAdmin') {
      header('Location: page_admin.php');
      exit;
  }
    // Requête pour vérifier l'utilisateur dans la BDD
    $query = $pdo->prepare("SELECT id, username, password FROM Utilisateurs WHERE username = :username");
    $query->execute(['username' => $inputUsername]);
    $user = $query->fetch();

    if ($user && $inputPassword === $user['password']) {
      // Stocke toutes les infos nécessaires dans $_SESSION
      $_SESSION['user'] = [
          'id' => $user['id'],
          'username' => $user['username'],
          'role' => 'user'
      ];
      header('Location: presentation.php');
      exit;
  }
  
    } else {
        // Si les identifiants sont incorrects
        $message = 'Nom d’utilisateur ou mot de passe incorrect.';
    }
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - Site réservation MMI</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <div class="grid-container">
    <div class="grid-item">
      <img src="img/baniere.png" alt="Image d'un tournage avec 3 hommes qui filment">
    </div>
  </div>

  <form action="index.php" method="POST" aria-labelledby="form-title">
    <h1 id="form-title">Connexion</h1>
    <div class="container-section">
      <div class="wrapper-div">
        <label for="username">Nom d'utilisateur :</label>
        <input type="text" id="username" name="username" 
        required aria-required="true">
        <small>obligatoire</small>
      </div>

      <div class="wrapper-div">
        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" 
        required aria-required="true">
        <small>obligatoire</small>
      </div>

      <button type="submit">Valider</button>
</div>

    <?php if ($message): ?>
      <p style="color: red;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
  </form>
</body>
</html>
