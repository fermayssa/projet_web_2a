<?php
include_once "../../config.php";

class GuideController{
    
    public function listGuide(){
       $sql="SELECT * FROM guide";
       $db=config::getConnexion();
       try{
        $list=$db->query($sql);
        return $list;
       }
       catch(Exception $e){
        die("Error:". $e->getMessage());
}
}

    public function addGuide($guide)
    {
        $sql="INSERT INTO guide
        VALUES(null, :titre, :description, :url, :date_creation, :idCategorie)";
        $db=config::getConnexion();
        try{
            $query=$db->prepare($sql);
            $query->execute([
                'titre'=>$guide->getTitre(),
                'description'=>$guide->getDescription(),
                'url'=>$guide->getUrl(),
                'date_creation'=>$guide->getDate_creation()->format('Y-m-d'),
                'idCategorie'=>$guide->getIdCategorie()
            ]);
        }
        catch(Exception $e)
        {
            echo "Error:". $e->getMessage();
        }
    }

    function deleteGuide($id)
    {
        $sql="DELETE FROM guide WHERE id = :id";
        $db=config::getConnexion();
        $req=$db->prepare($sql);
        $req->bindValue(':id', $id);

        try {
            $req->execute();
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }
    function showGuide($id)
    {
        $sql="SELECT * from guide where id = $id";
        $db=config::getConnexion();
        try{
            $query=$db->prepare($sql);
            $query->execute();
            $guide=$query->fetch();
            return $guide;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    function updateGuide($guide, $id)
{
    try{
        $db=config::getConnexion();

        $query=$db->prepare(
            'UPDATE guide SET 
                titre=:titre,
                description=:description,
                url=:url,
                date_creation=:date_creation,
                idCategorie=:idCategorie
            WHERE id=:id'
        );

        $query->execute([
            'id'=>$id,
            'titre'=>$guide->getTitre(),
            'description'=>$guide->getDescription(),
            'url'=>$guide->getUrl(), 
            'date_creation'=>$guide->getDate_creation()->format('Y-m-d'),
            'idCategorie'=>$guide->getIdCategorie()
        ]);

        echo $query->rowCount() . " records UPDATED successfully <br>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage(); 
    }
}
public function listGuideByCategory($idCategorie) {
    $sql = "SELECT g.id, g.titre, g.description, g.url, g.date_creation, c.nomCategorie 
            FROM guide g
            LEFT JOIN categorie c ON g.idCategorie = c.idCategorie
            WHERE g.idCategorie = :idCategorie
            ORDER BY g.date_creation ASC";

    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute(['idCategorie' => $idCategorie]);
        return $query->fetchAll();
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
public function listGuideWithCategory() {
    // SQL pour récupérer tous les guides avec leur catégorie
    $sql = "SELECT g.id, g.titre, g.description, g.url, g.date_creation, c.nomCategorie 
            FROM guide g
            JOIN categorie c ON g.idCategorie = c.idCategorie
            ORDER BY g.date_creation ASC";

    $db = config::getConnexion();
    try {
        $list = $db->query($sql);
        return $list->fetchAll();
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}

public function searchGuidesByTitle($searchTerm) {
    $sql = "SELECT g.id, g.titre, g.description, g.url, g.date_creation, c.nomCategorie 
            FROM guide g
            JOIN categorie c ON g.idCategorie = c.idCategorie
            WHERE g.titre LIKE :searchTerm";

    $db = config::getConnexion();
    try {
        $query = $db->prepare($sql);
        $query->execute(['searchTerm' => '%' . $searchTerm . '%']);
        return $query->fetchAll();
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}

public function popularcat(){
    $sql="SELECT c.nomCategorie, COUNT(g.id) AS videoCount
          FROM categorie c
          LEFT JOIN guide g ON c.idCategorie=g.idCategorie
          WHERE g.date_creation>=DATE_SUB(NOW(), INTERVAL 30 DAY)
          GROUP BY c.nomCategorie
          ORDER BY videoCount DESC";
    $db=config::getConnexion();
    try{
        return $db->query($sql)->fetchAll();
    }
    catch(Exception $e){
        die("Error: " . $e->getMessage());
    }
}





}


?>