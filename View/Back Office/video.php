<?php
include_once "../../Controller/guideC.php";


$searchTerm = '';

// Vérifier si 'search' est définie dans l'URL
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchTerm = $_GET['search'];  // Récupérer la valeur de 'search'
}


$guideC = new GuideController();
$list = [];

if (isset($_GET['idCategorie'])) {
    $idCategorie = $_GET['idCategorie'];
    $list = $guideC->listGuideByCategory($idCategorie);
} else {
    if ($searchTerm) {
        $list = $guideC->searchGuidesByTitle($searchTerm);
    } else {
        $list = $guideC->listGuideWithCategory();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Videos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Video Management</h1>

        <form action="" method="GET" class="mb-4">
            <div class="input-group">
                <!-- Valeur de recherche -->
                <input type="text" name="search" class="form-control" placeholder="Rechercher une vidéo par titre" value="<?= $searchTerm ?>">
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </div>
        </form>

        <!-- Add Button -->
        <div class="mb-3">
            <a href="afficher_categorie.php">
                <button class="btn btn-success">See Categories</button>
            </a>
        </div>

        <!-- Video Table -->
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Description</th>
                <th>URL</th>
                <th>Date Creation</th>
                <th>Catégorie</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($list as $guide): ?>
                <tr>
                    <td><?= $guide['id'] ?></td>
                    <td><?= $guide['titre'] ?></td>
                    <td><?= $guide['description'] ?></td>
                    <td><a href="<?= $guide['url'] ?>">Voir le guide</a></td>
                    <td><?= $guide['date_creation'] ?></td>
                    <td><?= $guide['nomCategorie'] ?></td>
                    <td>
                        <form action="update_guide.php" method="POST">
                            <input type="hidden" name="id" value="<?= $guide['id'] ?>" />
                            <button class="btn btn-primary btn-sm">Edit</button>
                        </form>
                        <form action="delete_guide.php" method="POST">
                            <input type="hidden" name="id" value="<?= $guide['id'] ?>" />
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
