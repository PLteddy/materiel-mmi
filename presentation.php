<?php
session_start();
if (!isset($_SESSION['user']['id'])) {
    header('Location: index.php');
    exit;
}

// Si l'utilisateur est connecté
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" lang="en">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réservation MMI</title>
  
  <link rel="stylesheet" href="style2.css">
</head>
<body>
  <header>
    <!-- Inclure le header -->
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
      <img src="img/baniere.png" alt="Image d'un tournage avec 3 hommes qui filment 
      avec inscrit Réservation du matériel en ligne pour les MMI avec le logo du BUT Métiers du multimédia et de l'internet de Chambéry en blanc">
      
    </div>


    <section class="instructions">

      <h1>Bienvenue sur le site de prêt !</h1>


      <div class="container-div">
        <p>Pour l'utiliser c'est simple !</p>
        <img class="info" src="img/information.png" alt="point d'information suplémentaire, appuyer dessus pour en savoir plus">
        <i class="info-texte">Pour commander sur le site, vous devez avoir remis <br>
        le chèque de caution de 800€ à l'administration de l'USMB <br>
        et apporter une attestation d'assurance de responsablilité civile.</i>
      </div>
      

      <div class="steps">
        <div class="step">
          <img src="img/un.png" alt="un 1 en 3D jaune avec des contours noir">
          <p>Choisissez le matériels<br> que vous voulez.</p>
        </div>
        <div class="step">
          <img src="img/deux.png" alt="un deux en 3D rose avec des contours noir">
          <p>Choisissez la période d'emprunt,<br> et ajoutez au panier.</p>
        </div>
        <div class="step">
          <img src="img/trois.png" alt="un trois en 3D rose clair avec des contours noir">
          <p>Quand vous avez fini,<br> validez votre panier,<br> l'administrateur traitera votre<br> commande et le tour est joué !</p>
        </div>
      </div>
      
    </section>
  
</body>
</html>
