<?php
session_start();
include_once("../Vue/main.php");
require_once("../Modele/demande_amis.php");

if(!isset($_SESSION['id'])){
    header("Location: Viewlogin.php");
    exit();
}
$demande = new DemandeAmis();

$receivedRequests = $demande->obtenirDemandesRecues($_SESSION['id']);
$sentRequests = $demande->obtenirDemandesEnvoyees($_SESSION['id']);
?>
<div class="requests-container">

<h>Demandes d'amis</h>

<div id="received-tab" class="tab-content active">

<h3>Demandes reçues (<?php echo count($receivedRequests); ?>)</h3>

<table border="1" width="100%" cellpadding="10">

<tr>
    <th>Nom</th>
    <th>Email</th>
    <th>Date</th>
    <th>Actions</th>
</tr>

<?php if(!empty($receivedRequests)) { ?>
    <?php foreach($receivedRequests as $req) { ?>
    <tr>
        <td><?php echo htmlspecialchars($req['demandeur_nom']); ?></td>
        <td><?php echo htmlspecialchars($req['demandeur_email']); ?></td>
        <td><?php echo date('d/m/Y H:i', strtotime($req['dateCreation'])); ?></td>
        <td>
            <a href="../Controlleur/controleurdemande.php?action=accepter&id=<?php echo $req['id']; ?>">Accepter</a>
            <a href="../Controlleur/controleurdemande.php?action=refuser&id=<?php echo $req['id']; ?>">Refuser</a>
        </td>
    </tr>
    <?php } ?>
<?php } else { ?>
<tr><td colspan="4">Aucune demande reçue</td></tr>
<?php } ?>

</table>

</div>

<div id="sent-tab" class="tab-content">

<h3>Demandes envoyées (<?php echo count($sentRequests); ?>)</h3>

<table border="1" width="100%" cellpadding="10">

<tr>
    <th>Nom</th>
    <th>Email</th>
    <th>Statut</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php if(!empty($sentRequests)) { ?>
    <?php foreach($sentRequests as $req) { ?>
    <tr>
        <td><?php echo htmlspecialchars($req['recepteur_nom']); ?></td>
        <td><?php echo htmlspecialchars($req['recepteur_email']); ?></td>
        <td><?php echo $req['statut']; ?></td>
        <td><?php echo date('d/m/Y H:i', strtotime($req['dateCreation'])); ?></td>
        <td>
            <?php if($req['statut'] == 'EN_ATTENTE') { ?>
                <a href="../Controlleur/controleurdemande.php?action=annuler&id=<?php echo $req['id']; ?>">Annuler</a>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
<?php } else { ?>
<tr><td colspan="5">Aucune demande envoyée</td></tr>
<?php } ?>

</table>

</div>

</div>
<style>
    body{
    font-family: Arial, sans-serif;
    background:#f4f6fb;
}

/* container */
.requests-container{
    width:85%;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

/* title */
.requests-container h{
    font-size:24px;
    font-weight:bold;
    color:#2c3e50;
    display:block;
    margin-bottom:20px;
    text-align:center;
}

/* tabs (optional styling if you add later) */
.tab-content{
    margin-top:20px;
}

/* headings */
h3{
    color:#34495e;
    margin-bottom:10px;
}

/* TABLE STYLE */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
}

/* header */
th{
    background:#4a90e2;
    color:white;
    padding:12px;
    text-align:left;
}

/* cells */
td{
    padding:12px;
    border-bottom:1px solid #eee;
}

/* hover */
tr:hover{
    background:#f0f7ff;
}

/* links actions */
a{
    text-decoration:none;
    font-weight:bold;
    margin-right:10px;
}

/* accept button */
a[href*="accepter"]{
    color:#27ae60;
}

/* refuse button */
a[href*="refuser"]{
    color:#e74c3c;
}

/* cancel button */
a[href*="annuler"]{
    color:#f39c12;
}

/* empty rows */
td[colspan]{
    text-align:center;
    color:#888;
    padding:20px;
}
    </style>