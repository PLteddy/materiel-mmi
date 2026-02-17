<?php
// Connexion à la base de données
$servername = 'ijtebowbascolm.mysql.db';
$dbname = 'ijtebowbascolm';
$username = 'ijtebowbascolm';
$password = 'BascolMelina2024';

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérification du type de requête
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'ajouter') {
        $categorie = $_POST['categorie'];
        $nom = $_POST['nom'];
        $description = $_POST['description'];
        $statut = $_POST['statut'];
        $photos = $_POST['photos'];

        try {
            $sql = "INSERT INTO Materiel (Categorie_id, nom, description, statut, photos)
                    VALUES (:categorie, :nom, :description, :statut, :photos)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':categorie' => $categorie,
                ':nom' => $nom,
                ':description' => $description,
                ':statut' => $statut,
                ':photos' => $photos
            ]);

            $id = $pdo->lastInsertId();
            echo json_encode([
                'success' => true,
                'nouveauMateriel' => [
                    'id' => $id,
                    'categorie' => $categorie,
                    'nom' => $nom,
                    'description' => $description,
                    'statut' => $statut,
                    'photos' => $photos
                ]
            ]);
        } catch (PDOException $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout : ' . $e->getMessage()
            ]);
        }
    } elseif ($action === 'supprimer') {
        $id = $_POST['id'];

        try {
            $sql = "DELETE FROM Materiel WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            echo json_encode(['success' => true, 'message' => 'Matériel supprimé avec succès !']);
        } catch (PDOException $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
            ]);
        }
    }
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 15; // Nombre de matériels par page
$offset = ($page - 1) * $limit;

// Récupérer les matériels avec limite et offset
try {
    $sql = "SELECT * FROM Materiel LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $materiels = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer le nombre total de matériels
    $total = $pdo->query("SELECT COUNT(*) FROM Materiel")->fetchColumn();
    $totalPages = ceil($total / $limit);

    // Récupérer les catégories
    $categoriesStmt = $pdo->query("SELECT * FROM Categorie");
    $categories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des matériels : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Page admin 2</title>
  <link rel="stylesheet" href="page_admin2.css">
</head>
<body>
<header>
<div class="logo">
      <a href="page_admin.php"><img src="img/iut.png" alt="Logo IUT"></a>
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
    <a href="gestion_materiel.php" class="menu-item">
    <img src="img/panier.png" alt="Page principal" class="icone-menu">
    Matériel
</a>
<a href="inventaire.php" class="menu-item">
    <img src="img/profil.png" alt="Inventaire" class="icone-menu">
    Inventaire
</a>

  </header>
    <div class="baniere-section">
      <img src="img/baniere.png" alt="Réservation matériel">

    </div>
    <div class="container">
        <?php
        // Afficher les matériels
        foreach ($materiels as $materiel) {
            echo '<div class="encadre">';
            echo '<img class="image" src="' . htmlspecialchars($materiel['photos']) . '" alt="' . htmlspecialchars($materiel['nom']) . '">';
            echo '<h2 class="titre">' . htmlspecialchars($materiel['nom']) . '</h2>';
            echo '<p class="description">Catégorie : ' . htmlspecialchars($materiel['Categorie_id']) . '</p>';
            echo '<p class="description">' . htmlspecialchars($materiel['description']) . '</p>';
            echo '<button class="moins" data-id="' . htmlspecialchars($materiel['id']) . '">-</button>';
            echo '</div>';
        }
        ?>

        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>">Précédent</a>
            <?php endif; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>">Suivant</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bouton Plus -->
    <div class="ajout">
        <button class="plus">+</button>
    </div>

<!-- Modal pour ajouter un matériel -->
<div id="modal-ajout" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
        <h2>Ajouter un matériel</h2>
        <form id="form-ajout">
            <label for="categorie">Catégorie :</label>
            <select id="categorie" name="categorie" required>
            <?php
// Récupérer toutes les catégories
$categories = $pdo->query("SELECT * FROM Categorie")->fetchAll(PDO::FETCH_ASSOC);
foreach ($categories as $cat) {
    if (!empty($cat['id']) && !empty($cat['categorie'])) { // Vérification des champs
        echo '<option value="' . htmlspecialchars($cat['id']) . '">' . htmlspecialchars($cat['categorie']) . '</option>';
    }
}
?>

            </select><br><br>

            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required><br><br>

            <label for="description">Description :</label>
            <textarea id="description" name="description" required></textarea><br><br>

            <label for="statut">Statut :</label>
            <select id="statut" name="statut" required>
                <option value="" disabled selected>Choisir un statut</option>
                <option value="Disponible">Disponible</option>
                <option value="Indisponible">Indisponible</option>
            </select><br><br>

            <label for="photos">Photo (URL) :</label>
            <input type="text" id="photos" name="photos" required><br><br>
            <button type="submit">Ajouter</button>
            <button type="button" id="fermer-modal">Fermer</button>
        </form>
    </div>
<script>
    // Ouverture du modal
    document.querySelector('.plus').addEventListener('click', function() {
        document.getElementById('modal-ajout').style.display = 'block';
    });

    document.getElementById('fermer-modal').addEventListener('click', function() {
        document.getElementById('modal-ajout').style.display = 'none';
    });

    // Gestion de l'ajout
    document.getElementById('form-ajout').addEventListener('submit', function(event) {
        event.preventDefault();

        const data = {
            action: 'ajouter',
            categorie: document.getElementById('categorie').value,
            nom: document.getElementById('nom').value,
            description: document.getElementById('description').value,
            statut: document.getElementById('statut').value,
            photos: document.getElementById('photos').value
        };

        fetch('gestion_materiel.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Matériel ajouté avec succès !');
                ajouterMaterielSurPage(result.nouveauMateriel);
                document.getElementById('modal-ajout').style.display = 'none';
            } else {
                alert(result.message || 'Erreur lors de l\'ajout.');
            }
        })
        .catch(error => console.error('Erreur:', error));
    });

    // Gestion de la suppression
    document.querySelectorAll('.moins').forEach(button => {
        button.addEventListener('click', function() {
            const materielId = this.getAttribute('data-id');

            if (confirm("Êtes-vous sûr de vouloir supprimer ce matériel ?")) {
                fetch('gestion_materiel.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'supprimer',
                        id: materielId
                    })
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert('Matériel supprimé avec succès !');
                        this.closest('.encadre').remove();
                    } else {
                        alert(result.message || 'Erreur lors de la suppression.');
                    }
                })
                .catch(error => console.error('Erreur:', error));
            }
        });
    });

    function ajouterMaterielSurPage(materiel) {
        const container = document.querySelector('.container');
        const encadre = document.createElement('div');
        encadre.classList.add('encadre');
        encadre.innerHTML = `
            <img class="image" src="${materiel.photos}" alt="${materiel.nom}">
            <h2 class="titre">${materiel.nom}</h2>
            <p class="description">Catégorie : ${materiel.categorie}</p>
            <p class="description">${materiel.description}</p>

            <button class="moins" data-id="${materiel.id}">-</button>
        `;
        container.prepend(encadre);

        // L'événement du bouton moins
        encadre.querySelector('.moins').addEventListener('click', function() {
            const materielId = this.getAttribute('data-id');
            if (confirm("Êtes-vous sûr de vouloir supprimer ce matériel ?")) {
                fetch('gestion_materiel.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'supprimer',
                        id: materielId
                    })
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert('Matériel supprimé avec succès !');
                        this.closest('.encadre').remove();
                    } else {
                        alert(result.message || 'Erreur lors de la suppression.');
                    }
                })
                .catch(error => console.error('Erreur:', error));
            }
        });
    }



</script>

</body>
</html>
