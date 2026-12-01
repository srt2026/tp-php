<?php
require("connexion.php");
$nom=$_GET["nom"];
$sql="DELETE FROM serveur WHERE nom='$nom'";
mysqli_query($connexion , $sql);
echo "Supprime avec succes <br>";
echo "<a href ='formulaire.html'>Retour<a/>";
?>