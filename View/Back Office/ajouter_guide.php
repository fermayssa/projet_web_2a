    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Videos</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>

    <form id="addGuide" action="" method="POST">
    <input type="hidden" name="idCategorie" value="<?php echo $_GET['idCategorie']; ?>">
        <div class="mb-3">
            <label for="videoTitle" class="form-label">Video Title</label>
            <input type="text" class="form-control" name="titre" id="titre">
            <p id="result1"></p>
        </div>
        <div class="mb-3">
            <label for="videoDescription" class="form-label">Description</label>
            <textarea class="form-control" name="description" id="description" rows="3"></textarea>
            <p id="result2"></p>
        </div>
        <div class="mb-3">
            <label for="videoURL" class="form-label">Video URL</label>
            <input type="url" class="form-control" name="url" id="url">
            <p id="result3"></p>
        </div>
        <div class="mb-3">
            <label for="videoURL" class="form-label">Date</label>
            <input type="date" class="form-control" name="date_creation" id="date_creation">
            <p id="result4"></p>
        </div>
        <button type="submit" class="btn btn-success">Add Video</button>
        <a href="video.php" class="btn btn-success">Go to Videos</a>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>    

    </body>
    </html>

    <?php
    include_once "../../config.php";
    include_once "../../Model/guide.php";
    include_once "../../Controller/guideC.php";

    $error = "";

$guide=null;
$guideController=new GuideController();


if (
    isset($_POST["titre"])  && $_POST["description"] && $_POST["url"] && $_POST["date_creation"] && $_POST["idCategorie"]) {
    if (
        !empty($_POST["titre"])  && !empty($_POST["description"]) && !empty($_POST["url"]) && !empty($_POST["date_creation"] && !empty($_POST["idCategorie"]))
    
    ) {
        $guide=new Guide(null, $_POST['titre'], $_POST['description'], $_POST['url'], new DateTime($_POST['date_creation']), (int) $_POST['idCategorie']);
        //
            
        $guideController->addGuide($guide);

        header('Location:afficher_categorie.php');
    } else
        $error = "Missing information";
}
    ?>