<?php
include_once "../../Controller/guideC.php";
include "../../Model/guide.php";

if (isset($_POST['titre'], $_POST['description'], $_POST['url'], 
              $_POST['date_creation'])) {


$date_creation = new DateTime($_POST['date_creation']);
$guide=new Guide(null, $_POST['titre'],$_POST['description'],$_POST['url'],$date_creation);
$GuideController=new GuideController();
$GuideController->addGuide($guide);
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

        <!-- Add Button to trigger modal -->
        <div class="mb-3">
            <a href="ajouter_guide.php">
            <button class="btn btn-success">Add Video</button>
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
            </tr>

            <?php
            include_once "../../Controller/guideC.php";


            $guideC=new GuideController();
            $list=$guideC->listGuide();
            foreach ($list as $guide) {
                echo "<tr>
                        <td>" . $guide['id'] . "</td>
                        <td>" . $guide['titre'] . "</td>
                        <td>" . $guide['description'] . "</td>
                        <td><a href='" . $guide['url'] . "'>Voir le guide</a></td>
                        <td>" . $guide['date_creation'] . "</td>
                        <td>
                            
                            <form action='update_guide.php' method='POST'>
                            <input type='hidden' name='id' value='". $guide['id']. "'/>
                            <button class='btn btn-primary btn-sm'>Edit</button>
                            </form>
                            <form action='delete_guide.php' method='POST'>
                            <input type='hidden' name='id' value='" . $guide['id']. "'/>
                            <button class='btn btn-danger btn-sm'>Delete</button>
                            </form>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>