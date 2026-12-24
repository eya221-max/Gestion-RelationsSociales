<?php
session_start();

require_once(__DIR__ . "/../Modele/demande_amis.php");
require_once(__DIR__ . "/../Modele/Connexion.php");
require_once(__DIR__ . "/../Modele/Notifications.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Vue/Viewlogin.php");
    exit();
}
$userId = (int) $_SESSION['id'];
$demande = new DemandeAmis();
$notifModel = new Notifications();


$receivedRequests = $demande->obtenirDemandesRecues($userId);
$sentRequests = $demande->obtenirDemandesEnvoyees($userId);


if(isset($_GET['action']) && $_GET['action']=="send"){

    if(!isset($_SESSION['id'])){
        header("Location: ../Vue/Viewlogin.php");
        exit();
    }
    $userId = $_SESSION['id'];
    $recepteurId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
    if($recepteurId <=0){
        die("ID invalide");
    }
    if($userId == $recepteurId){
        die("Action interdite");
    }
    $result = $demande->envoyer($userId,$recepteurId);
    if(!$result){
        $_SESSION['message']="Demande déjà envoyée";
        header("Location: ../Vue/Viewdemande.php");
        exit();
    }
    $notifModel->ajouter($recepteurId,"demandeAmitie",$result);
    header("Location: ../Vue/Viewdemande.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == "accepter") {
    $demandeId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($demandeId <= 0) {
        die("ID invalide");
    }
    $demande->accepter($demandeId);
    header("Location: ../Vue/Viewdemande.php");
    exit();
}
if (isset($_GET['action']) && $_GET['action'] == "refuser") {
    $demandeId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($demandeId <= 0) {
        die("ID invalide");
    }
    $demande->refuser($demandeId);
    header("Location: ../Vue/Viewdemande.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == "annuler") {
    $demandeId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $userId = $_SESSION['id'] ?? null;
    if ($demandeId > 0 && $userId) {
    $result = $demande->annuler($demandeId, $userId);
    header("Location: ../Vue/Viewdemande.php");
    exit();
}
}
?>

