<?php
include_once "../../Controller/categorieC.php";
include "../../Model/categorie.php";

if (isset($_POST['nomCategorie'])) {


$categorie=new Categorie(null, $_POST['nomCategorie']);
$CategorieController=new CategorieController();
$CategorieController->addCategorie($categorie);
header('Location: afficher_categorie.php');
        exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Categories Management</h1>

    <!-- Add Category Form -->
    <form id="addCategorie" action="" method="POST" class="mb-4">
        <div class="mb-3">
            <label for="nomCategorie" class="form-label">Category Name</label>
            <input type="text" name="nomCategorie" id="nomCategorie" class="form-control">
            <p id="result1"></p>
        </div>
        <button type="submit" class="btn btn-success">Add Category</button>
    </form>

    <script src="js/script2.js"></script>

</body>
</html>


    