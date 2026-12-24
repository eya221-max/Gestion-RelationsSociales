<?php

include_once("Connexion.php");

class DemandeAmis{

    private $id;
    private $demandeur_id;
    private $recepteur_id;
    private $statut;
    private $dateCreation;
    function __construct($id=null,$demandeur_id=null,$recepteur_id=null,$statut=null,$dateCreation=null){
        $this->id=$id;
        $this->demandeur_id=$demandeur_id;
        $this->recepteur_id=$recepteur_id;
        $this->statut=$statut;
        $this->dateCreation=$dateCreation;
    }
    function __get($att){
        return $this->$att ?? null;
    }
    function __set($att,$val){
        $this->$att=$val;
    }
    function __isset($att){
        return isset($this->$att);
    }
    function __toString(){
     return $this->id." - ".$this->demandeur_id." - ".$this->recepteur_id." - ".$this->statut." - ".$this->dateCreation;
    }
public function envoyer($demandeur_id, $recepteur_id)
{
    global $bdd;
    if($demandeur_id == $recepteur_id){
        return false;
    }
     $stmt = $bdd->prepare("SELECT id FROM demande_amis WHERE (demandeur_id = ? AND recepteur_id = ?)OR(demandeur_id = ? AND recepteur_id = ?)LIMIT 1");
    $stmt->execute([$demandeur_id,$recepteur_id,$recepteur_id, $demandeur_id]);
    if( $stmt->fetch()){
        return false; 
    }
    $stmt = $bdd->prepare("INSERT INTO demande_amis (demandeur_id, recepteur_id, statut, dateCreation) VALUES (?, ?, 'EN_ATTENTE', NOW())");
    $stmt->execute([$demandeur_id, $recepteur_id]);
    return $bdd->lastInsertId();
}

    public function accepter($demandeId)
    {
        global $bdd;
        $stmt = $bdd->prepare("SELECT * FROM demande_amis WHERE id = :id");
        $stmt->bindParam(":id", $demandeId);
        $stmt->execute();
        $demande = $stmt->fetch(PDO::FETCH_ASSOC);
        if(!$demande) {
            return false;
        }
        $stmt = $bdd->prepare("UPDATE demande_amis SET statut = 'ACCEPTEE' WHERE id = :id");
        $stmt->bindParam(":id", $demandeId);
        $stmt->execute();
        $this->ajouterAmitie($demande['demandeur_id'], $demande['recepteur_id']);
        $notif = new Notifications();
        $notif->ajouter($demande['demandeur_id'], 'demandeAcceptée', $demandeId);       
        return true;
      
    }

    public function refuser($demandeId)
    {
        global $bdd;    
        $stmt = $bdd->prepare("SELECT * FROM demande_amis WHERE id = :id");
        $stmt->bindParam(":id", $demandeId);
        $stmt->execute();
        $demande = $stmt->fetch(PDO::FETCH_ASSOC);   
        if( empty($demande['id'])) {
        return false;
      }
        $stmt = $bdd->prepare("UPDATE demande_amis SET statut = 'REJETEE' WHERE id = :id");
        $stmt->bindParam(":id", $demandeId);
        $stmt->execute();

        $notif = new Notifications();
       $notif->ajouter($demande['demandeur_id'],'demandeRefusée',$demandeId);  
        return true;
     
    }
    
    private function sontAmis($user1, $user2)
    {
        global $bdd;
        $stmt = $bdd->prepare("SELECT * FROM amis 
                               WHERE (utilisateur1_id = :user1 AND utilisateur2_id = :user2) 
                               OR (utilisateur1_id = :user2 AND utilisateur2_id = :user1)");
        $stmt->bindParam(":user1", $user1);
        $stmt->bindParam(":user2", $user2);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }    
    private function demandeExiste($demandeur_id, $recepteur_id)
    {
        global $bdd;
        $stmt = $bdd->prepare("SELECT * FROM demande_amis 
                               WHERE (demandeur_id = :demandeur_id AND recepteur_id = :recepteur_id)
                               OR (demandeur_id = :recepteur_id AND recepteur_id = :demandeur_id)");
        $stmt->bindParam(":demandeur_id", $demandeur_id);
        $stmt->bindParam(":recepteur_id", $recepteur_id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    
 private function ajouterAmitie($user1, $user2)
{
    global $bdd;
    $stmt = $bdd->prepare(" SELECT * FROM amis 
        WHERE (utilisateur1_id = ? AND utilisateur2_id = ?)
        OR (utilisateur1_id = ? AND utilisateur2_id = ?)");
    $stmt->execute([$user1, $user2, $user2, $user1]);
    if($stmt->fetch()){
        return false; 
    }
    $stmt = $bdd->prepare(" INSERT INTO amis (utilisateur1_id, utilisateur2_id, dateCreation) 
        VALUES (:user1, :user2, NOW())");
    $stmt->bindParam(":user1", $user1);
    $stmt->bindParam(":user2", $user2);
    $stmt->execute();
    return true;
}
    
    public function obtenirDemandesRecues($userId)
    {
        global $bdd;
        $stmt = $bdd->prepare("SELECT d.*, u.nom as demandeur_nom, u.email as demandeur_email 
                               FROM demande_amis d
                               JOIN utilisateurs u ON d.demandeur_id = u.id
                               WHERE d.recepteur_id = :userId AND d.statut = 'EN_ATTENTE'
                               ORDER BY d.dateCreation DESC");
        $stmt->bindParam(":userId", $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function obtenirDemandesEnvoyees($userId)
    {
        global $bdd;
        $stmt = $bdd->prepare("SELECT d.*, u.nom as recepteur_nom, u.email as recepteur_email 
                               FROM demande_amis d
                               JOIN utilisateurs u ON d.recepteur_id = u.id
                               WHERE d.demandeur_id = :userId
                               ORDER BY d.dateCreation DESC");
        $stmt->bindParam(":userId", $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
  public function annuler($demandeId, $userId)
{
    global $bdd;
    $stmt = $bdd->prepare("SELECT * FROM demande_amis WHERE id = :id AND demandeur_id = :userId");
    $stmt->bindParam(":id", $demandeId);
    $stmt->bindParam(":userId", $userId);
    $stmt->execute();
    $demande = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$demande) {
        return false;
    }
    $stmt = $bdd->prepare("DELETE FROM demande_amis WHERE id = :id");
    $stmt->bindParam(":id", $demandeId);
    return $stmt->execute();
}
}
?>