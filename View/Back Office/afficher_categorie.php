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
        <h1 class="mb-4">Liste des catégories</h1>

        <!-- Add Button to trigger modal -->
        <a href="ajouter_categorie.php"><button type="submit" class="btn btn-success">Add Category</button></a>

        <!-- Video Table -->
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Nom du categorie</th>
                <th>Action</th>
                <th>Nombre de vidéos</th>
            </tr>

            <?php
            include_once "../../Controller/categorieC.php";
            include_once "../../Controller/guideC.php";

            $guideC = new GuideController();
            $categorieC = new CategorieController();
            $list = $categorieC->listCategorie();

            // Fetch the statistics for each category
            $popularCategories = $guideC->popularcat();

            foreach ($list as $categorie) {
                // Find the video count for the current category
                $videoCount = 0;
                foreach ($popularCategories as $stat) {
                    if ($stat['nomCategorie'] === $categorie['nomCategorie']) {
                        $videoCount = $stat['videoCount'];
                        break;
                    }
                }

                echo "<tr>
                        <td>" . $categorie['idCategorie'] . "</td>
                        <td>" . $categorie['nomCategorie'] . "</td>
                        <td>
                            <form action='video.php' method='GET'>
                                <input type='hidden' name='idCategorie' value='". $categorie['idCategorie']. "'/>
                                <button class='btn btn-primary btn-sm'>See Videos</button>
                            </form>
                            <form action='ajouter_guide.php' method='GET'>
                                <input type='hidden' name='idCategorie' value='". $categorie['idCategorie']. "'/>
                                <button class='btn btn-primary btn-sm'>Ajouter Video</button>
                            </form>
                            <form action='update_categorie.php' method='POST'>
                                <input type='hidden' name='idCategorie' value='" . $categorie['idCategorie']. "'/>
                                <button class='btn btn-danger btn-sm'>Edit</button>
                            </form>
                            <form action='delete_categorie.php' method='POST'>
                                <input type='hidden' name='idCategorie' value='" . $categorie['idCategorie']. "'/>
                                <button class='btn btn-danger btn-sm'>Delete</button>
                            </form>
                        </td>
                        <td>" . $videoCount . "</td>
                      </tr>";
            }
            ?>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
