<?php
require("connexion.php");
$ancien_nom =$_POST["ancien_nom"];
$nom =$_POST["nom"];
$filiere  =$_POST["filiere"];
$sql = "UPDATE serveur SET nom='$nom',filiere='$filiere' WHERE nom='$ancien_nom'";
mysqli_query($connexion,$sql);
echo "Modifier avec succes <br>";
echo"<a href='formulaire.html'>Retour<a/>";;
?>