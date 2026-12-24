<?php
session_start();

require_once("../Modele/Connexion.php");
require_once("../Modele/Notifications.php");
$userId = $_SESSION['user_id'] ?? $_SESSION['id'];

if(!$userId){
    header("Location: ../Vue/Viewlogin.php");
    exit();
}

$notifModel = new Notifications();
$notifications = $notifModel->obtenirNotifications($userId);
if (isset($_GET['action'])) {

    if ($_GET['action'] == "markRead") {
        $notifId = isset($_GET['id']) ? $_GET['id'] : 0;
        if ($notifId > 0) {
            $notifModel->marquerCommeLue($notifId);
        }
        header("Location: controleurNotifications.php");
        exit();
    }
    if ($_GET['action'] == "markAllRead") {
        $notifModel->marquerToutCommeLu($userId);
        header("Location: controleurNotifications.php");
        exit();
    }  
    if ($_GET['action'] == "countUnread") {
        $count = $notifModel->compterNonLues($userId);
        header('Content-Type: application/json');
        echo json_encode(['count' => $count]);
        exit();
    }
}
include("../Vue/Viewnotifications.php");
?>