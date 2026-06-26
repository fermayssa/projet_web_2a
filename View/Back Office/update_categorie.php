<?php

include '../../Controller/categorieC.php';
include_once '../../Model/categorie.php';


$error="";

$guide=null;
// create an instance of the controller
$categorieController=new categorieController();


if (
    isset($_POST["nomCategorie"])) {
    if (
        !empty($_POST["nomCategorie"])) {
        $categorie=new Categorie(null, $_POST['nomCategorie']);
        //
        
        $categorieController->updateCategorie($categorie, $_POST['idCategorie']);

       header('Location:afficher_categorie.php');
    } else
        $error="Missing information";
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

    <?php
    if (isset($_POST['idCategorie'])) {
        $categorie=$categorieController->showCategorie($_POST['idCategorie']);
       
    ?>

<div class="container mt-5">
    <h1 class="mb-4">Categories Management</h1>

    <!-- Add Category Form -->
    <form action="" method="POST" class="mb-4">
    <div class="mb-3">
    <input type='hidden' name='idCategorie' value="<?php echo $_POST['idCategorie'] ?>">
    </div>
        <div class="mb-3">
            <label for="nomCategorie" class="form-label">Category Name</label>
            <input type="text" name="nomCategorie" id="nomCategorie" class="form-control" value="<?php echo $categorie['nomCategorie'] ?>">
        </div>
        <button type="submit" class="btn btn-success">Add Category</button>
    </form>
    <?php
    }
    ?>

</body>
</html>