<?php
try
{
	$bdd = new PDO('mysql:host=localhost;dbname=gestiondesrelationssociales', 'root', '');
    //var_dump($bdd);
}
catch (PDOException $e)
{
	die('Erreur : ' . $e->getMessage());
}
?>
