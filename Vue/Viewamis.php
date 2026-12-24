<?php

include_once("../Vue/main.php");

$friends = $friends ?? [];
?>

<div class="friends-container">

    
     <h2>Rechercher des Amis</h2>
    <form method="POST" action="../Controlleur/controleuramis.php" class="search-form">
        <input type="hidden" name="page" value="users">
        <input type="hidden" name="action" value="search">
        <div class="form-group">
            <input type="text" name="keyword" placeholder="Rechercher par nom ou email..." value="<?php echo isset($_POST['keyword']) ? htmlspecialchars($_POST['keyword']) : ''; ?>">
            <button type="submit" name="recherche">Rechercher</button><br><br>
        </div>
    </form>
    <h3>Mes amis (<?= count($friends); ?>)</h3>
    <?php if(!empty($friends)){ ?>

        <table border="1" width="90%" cellpadding="10">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($friends as $f){ ?>

                <tr>

                    <td style="text-align:center;">

                        <?php if(!empty($f['image'])){ ?>

                            <img
                                src="../uploads/<?= htmlspecialchars($f['image']); ?>"
                                width="40"
                                height="40"
                                style="border-radius:50%;object-fit:cover;"
                            >

                        <?php }else{ ?>
                            <div><?= strtoupper(substr($f['nom'] ?? '?',0,1)); ?></div>
                        <?php } ?>
                    </td>
                
                    <td><?= htmlspecialchars($f['nom'] ?? 'Inconnu'); ?></td>
                
                    <td><?= htmlspecialchars($f['email'] ?? ''); ?></td>
                    <td>
                        <a href="../Controlleur/controleuramis.php?action=supprimer&friend_id=<?= $f['id']; ?>"
                            onclick="return confirm('Supprimer cet ami ?')"
                            style="color:red;text-decoration:none;">
                            🗑 Supprimer
                        </a>
                    </td>

                </tr>
             <?php }?>
            <?php }else{?>
          
        <p>
            Vous n'avez pas encore d'amis.
        </p>
            </tbody>
        </table>
    <?php } ?>

</div>
<style>
    /* Titre */
h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

/* Formulaire */
.search-form {
    width: 100%;
    max-width: 500px;
    margin: 20px auto;
}

/* Groupe */
.search-form .form-group {
    display: flex;
    gap: 10px;
}

/* Champ de recherche */
.search-form input[type="text"] {
    flex: 1;
    padding: 12px 15px;
    border: 2px solid #ddd;
    border-radius: 25px;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
}

.search-form input[type="text"]:focus {
    border-color: #4CAF50;
    box-shadow: 0 0 8px rgba(76, 175, 80, 0.3);
}

/* Bouton */
.search-form button {
    padding: 12px 20px;
    border: none;
    border-radius: 25px;
    background-color: #4CAF50;
    color: white;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

.search-form button:hover {
    background-color: #45a049;
    transform: scale(1.05);
}

.search-form button:active {
    transform: scale(0.98);
}
    body {
    font-family: Arial, sans-serif;
    background: #f5f7fb;
}

/* container */
.friends-container {
    width: 90%;
    margin: 40px auto;
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

/* title */
.friends-container h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 20px;
}

/* table */
.friends-container table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
}

/* header */
.friends-container thead {
    background: #4a90e2;
    color: white;
}

.friends-container th,
.friends-container td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

/* rows hover */
.friends-container tbody tr:hover {
    background: #f0f6ff;
}

/* photo */
.friends-container img {
    border: 2px solid #ddd;
}

/* first letter avatar */
.friends-container td div {
    width: 40px;
    height: 40px;
    margin: auto;
    border-radius: 50%;
    background: #4a90e2;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

/* delete link */
.friends-container a {
    color: #e74c3c;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}

.friends-container a:hover {
    color: #c0392b;
}

/* empty message */
.friends-container p {
    text-align: center;
    padding: 20px;
    color: #777;
}
    </style>