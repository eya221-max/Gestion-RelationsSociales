<?php include_once("../Vue/main.php") ?>
<div class="form-container">
    <h2>Connexion</h2>
    <form method="POST" action="../Controlleur/controleurutilisateur.php">
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br><br>
        </div>
        
        <div class="form-group">
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required><br><br>
        </div>
        
        <button type="submit" name="login">Se connecter</button><br><br>
        
        <p>Pas encore de compte ? <a href="../Vue/Viewinscription.php">S'inscrire</a></p>
    </form>
</div>
<style>
/* ===== RESET ===== */
{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* ===== BODY ===== */
body{
    background: linear-gradient(135deg,#4facfe,#00f2fe);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* ===== FORM CONTAINER ===== */
.form-container{
    background:white;
    padding:40px;
    width:350px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    text-align:center;
}

/* ===== TITLE ===== */
.form-container h2{
    margin-bottom:20px;
    color:#333;
}

/* ===== FORM GROUP ===== */
.form-group{
    margin-bottom:15px;
    text-align:left;
}

.form-group label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
    color:#555;
}

/* ===== INPUT ===== */
.form-group input{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
    outline:none;
    transition:0.3s;
}

.form-group input:focus{
    border-color:#4facfe;
    box-shadow:0 0 5px rgba(79,172,254,0.5);
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    background:#4facfe;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#007bff;
}

/* ===== LINK ===== */
p{
    margin-top:15px;
}

a{
    text-decoration:none;
    color:#4facfe;
    font-weight:bold;
}

a:hover{
    text-decoration:underline;
}
</style>