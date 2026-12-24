<?php
class Amis{
    private $id;
    private $utilisateur1_id;
    private $utilisateur2_id;
    private $dateCreation;

    public function __construct($id=null, $utilisateur1_id=null, $utilisateur2_id=null, $dateCreation=null)
    {
        $this->id = $id;
        $this->utilisateur1_id = $utilisateur1_id;
        $this->utilisateur2_id = $utilisateur2_id;
        $this->dateCreation = $dateCreation;
    }

    public function __get($att)
    {
        if (!isset($this->$att))
            return "erreur. Attribut non défini!";
        return $this->$att;
    }

    public function __set($att, $val)
    {
        $this->$att = $val;
    }

    public function __isset($att)
    {
        return isset($this->$att);
    }

   public function obtenirAmis($utilisateurId){
    global $bdd;

    $sql = " SELECT u.id, u.nom, u.email, u.image
        FROM utilisateurs u
        WHERE u.id IN (
            SELECT utilisateur1_id FROM amis WHERE utilisateur2_id = :utilisateurId
            UNION
            SELECT utilisateur2_id FROM amis WHERE utilisateur1_id = :utilisateurId
        )
        ORDER BY u.nom
    ";
    $stmt = $bdd->prepare($sql);
    $stmt->bindValue(':utilisateurId', $utilisateurId, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function supprimer($utilisateur1Id, $utilisateur2Id){
        global $bdd;

        $sql = "DELETE FROM amis
                WHERE (utilisateur1_id = :user1 AND utilisateur2_id = :user2)
                   OR (utilisateur1_id = :user2 AND utilisateur2_id = :user1)";
        $stmt = $bdd->prepare($sql);
        return $stmt->execute([
            'user1'=>$utilisateur1Id,
            'user2'=>$utilisateur2Id
        ]);
    }

  
       // VERIFIER AMITIE
    public function existe($utilisateur1Id, $utilisateur2Id){
        global $bdd;

        $sql = "SELECT 1 FROM amis
                WHERE (utilisateur1_id=:u1 AND utilisateur2_id=:u2)
                   OR (utilisateur1_id=:u2 AND utilisateur2_id=:u1)";

        $stmt = $bdd->prepare($sql);
        $stmt->execute([
            'u1'=>$utilisateur1Id,
            'u2'=>$utilisateur2Id
        ]);
        return $stmt->rowCount() > 0;
    }

        //AJOUTER AMI
    public function ajouter($utilisateur1Id, $utilisateur2Id){
        global $bdd;
        if($this->existe($utilisateur1Id,$utilisateur2Id)){
            return false;
        }
        $sql="INSERT INTO amis(utilisateur1_id,utilisateur2_id,dateCreation)
              VALUES(:u1,:u2,NOW())";
        $stmt=$bdd->prepare($sql);

        return $stmt->execute([
            'u1'=>$utilisateur1Id,
            'u2'=>$utilisateur2Id
        ]);
    }
    public static function compterAmis($utilisateurId){
        global $bdd;

        $sql="SELECT COUNT(*) total FROM amis
              WHERE utilisateur1_id=:id
                 OR utilisateur2_id=:id";

        $stmt=$bdd->prepare($sql);
        $stmt->execute(['id'=>$utilisateurId]);

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
 public static function rechercher($motCle, $userIdCourant)
{
    global $bdd;

    $stmt = $bdd->prepare(" SELECT u.id, u.nom, u.email, u.image,
        CASE
            WHEN d.statut = 'ACCEPTEE' THEN 'friends'
            WHEN d.statut = 'EN_ATTENTE' AND d.demandeur_id = :me THEN 'pending_sent'
            WHEN d.statut = 'EN_ATTENTE' AND d.recepteur_id = :me THEN 'pending_received'
            ELSE 'none'
        END AS status
        FROM utilisateurs u
        LEFT JOIN demande_amis d
        ON (
            (d.demandeur_id = :me AND d.recepteur_id = u.id)
            OR
            (d.recepteur_id = :me AND d.demandeur_id = u.id)
        )
        WHERE (u.nom LIKE :motCle OR u.email LIKE :motCle)
        AND u.id != :me
        ORDER BY u.nom
    ");

    $stmt->bindValue(":motCle", "%".$motCle."%");
    $stmt->bindValue(":me", $userIdCourant);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
?>