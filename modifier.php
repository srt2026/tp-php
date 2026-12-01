 <?php
 $nom=$_GET["nom"];
 ?>
 <form action= "modifier_traitement.php" method="post">
	<input type="hidden" name="ancien_nom"
	value="<?php echo $nom; ?>">
	Nom: <input type="text" name="nom" value="<?php echo $nom; ?>"><br>
	Filiere: <input type="text" name="filiere"><br>
	<input type="submit" value="Modifier">
	</form>