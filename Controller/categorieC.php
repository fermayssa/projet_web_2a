<?php
include_once "../../config.php";

class CategorieController{

    public function listCategorie(){
        $sql="SELECT * FROM categorie";
        $db=config::getConnexion();
        try{
         $list=$db->query($sql);
         return $list;
        }
        catch(Exception $e){
         die("Error:". $e->getMessage());
 }
 }

    public function afficheGuide($idCategorie){
        try{
            $pdo=config::getConnexion();
            $query=$pdo->prepare("SELECT * FROM guide where categorie=:id");
            $query->execute(['id' => $idCategorie]);
            return $query->fetchAll();
        } catch (PDException $e){
            echo $e->getMessage();
        }
    }

    public function afficheCategorie(){
        try{
            $pdo=config::getConnexion();
            $query=$pdo->prepare("SELECT * FROM categorie");
            $query->execute();
            return $query->fetchAll();
        } catch (PDException $e){
            echo $e->getMessage();
        }
    }

    public function addCategorie($categorie)
    {
        $sql="INSERT INTO categorie
        VALUES(null, :nomCategorie)";
        $db=config::getConnexion();
        try{
            $query=$db->prepare($sql);
            $query->execute([
                'nomCategorie'=>$categorie->getNom()
            ]);
        }
        catch(Exception $e)
        {
            echo "Error:". $e->getMessage();
        }
    }

    function deleteCategorie($idCategorie)
    {
        $sql="DELETE FROM categorie WHERE idCategorie= :idCategorie";
        $db=config::getConnexion();
        $req=$db->prepare($sql);
        $req->bindValue(':idCategorie', $idCategorie);

        try {
            $req->execute();
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }
    function updateCategorie($categorie, $idCategorie)
{
    try{
        $db=config::getConnexion();

        $query=$db->prepare(
            'UPDATE categorie SET 
                nomCategorie=:nomCategorie
            WHERE idCategorie=:idCategorie'
        );

        $query->execute([
            'idCategorie'=>$idCategorie,
            'nomCategorie'=>$categorie->getNom()
        ]);

        echo $query->rowCount() . " records UPDATED successfully <br>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage(); 
    }
}
function showCategorie($idCategorie)
    {
        $sql="SELECT * from categorie where idCategorie = $idCategorie";
        $db=config::getConnexion();
        try{
            $query=$db->prepare($sql);
            $query->execute();

            $categorie=$query->fetch();
            return $categorie;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}

?>