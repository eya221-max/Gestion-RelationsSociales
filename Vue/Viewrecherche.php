<?php 
session_start();
include_once("../Vue/main.php");

$resultats = $_SESSION['resultatsRecherche'] ?? []; 

?>

<div class="search-container">
    <h2>Rechercher des utilisateurs</h2>
    
    <form method="POST" action="../Controlleur/controleurutilisateur.php" class="search-form">
        <div class="form-group">
            <input type="text" name="keyword" placeholder="Rechercher par nom ou email..." value="<?php echo isset($_POST['keyword']) ? htmlspecialchars($_POST['keyword']) : ''; ?>">
            <button type="submit" name="recherche">Rechercher</button><br><br>
        </div>
    </form>
   
<?php if(!empty($resultats)){ ?>

<table border="1" width="90%" cellpadding="5">

    <tr>
        <th>Photo</th>
        <th>Nom</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

  <?php foreach($resultats as $u){ ?>
<tr>
    <td>
    <?php if(!empty($u['image'])) { ?>
        <img src="../uploads/<?php echo htmlspecialchars($u['image']); ?>" width="50" height="50"  style="border-radius:50%; object-fit:cover;">
    <?php } else { ?>
        <div>
            <?php echo strtoupper(substr($u['nom'],0,1)); ?>
        </div>
    <?php } ?>
</td>
    <td><?php echo htmlspecialchars($u['nom']); ?></td>
    <td><?php echo htmlspecialchars($u['email']); ?></td>

    <td>
        <?php if($u['status'] == 'friends'){ ?>
            <span style="color:green;">Déjà amis</span>

        <?php } elseif($u['status'] == 'pending_sent'){ ?>
            <span style="color:orange;">Demande envoyée</span>

        <?php } elseif($u['status'] == 'pending_received'){ ?>
            <span style="color:blue;">Demande reçue</span>

        <?php } else { ?>
            <a href="../Controlleur/controleurdemande.php?action=send&user_id=<?php echo $u['id']; ?>">
                Envoyer demande
            </a>
        <?php } ?>
    </td>
</tr>

<?php } ?>

</table>

<?php } else { ?>

<p>Aucun utilisateur trouvé.</p>

<?php } ?>

</div>
<style>
    body {
    font-family: Arial, sans-serif;
    background: #f4f6fb;
}

/* container */
.search-container {
    width: 90%;
    margin: 40px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* title */
.search-container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2c3e50;
}

/* search form */
.search-form {
    display: flex;
    justify-content: center;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    gap: 10px;
    width: 100%;
    max-width: 500px;
}

.search-form input[type="text"] {
    flex: 1;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid #ddd;
    outline: none;
    transition: 0.3s;
}

.search-form input[type="text"]:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 5px rgba(74,144,226,0.3);
}

.search-form button {
    padding: 10px 15px;
    border: none;
    border-radius: 10px;
    background: #4a90e2;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}

.search-form button:hover {
    background: #357bd8;
}

/* table */
.search-container table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
}

/* header */
.search-container th {
    background: #4a90e2;
    color: white;
    padding: 12px;
    text-align: center;
}

/* cells */
.search-container td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

/* hover */
.search-container tr:hover {
    background: #f0f6ff;
}

/* avatar */
.search-container img {
    border-radius: 50%;
}

/* letter avatar */
.search-container td div {
    width: 50px;
    height: 50px;
    margin: auto;
    border-radius: 50%;
    background: #4a90e2;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

/* status styles */
.search-container span {
    font-weight: bold;
}

.search-container span[style*="green"] {
    color: #27ae60 !important;
}

.search-container span[style*="orange"] {
    color: #f39c12 !important;
}

/* link button */
.search-container a {
    text-decoration: none;
    color: #4a90e2;
    font-weight: bold;
    transition: 0.3s;
}

.search-container a:hover {
    color: #2c3e50;
}

/* empty message */
.search-container p {
    text-align: center;
    color: #777;
    padding: 20px;
}
    </style>