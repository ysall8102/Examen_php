<?php require_once'datas.php'?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulaire</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <?php require_once'menu.php'?>

  
    <form method= "POST" action="index.php" >
        <label for=""> Nom du produit</label> <br>
        <input type="text" name="nom" ><br>
        <label for="">Catégorie</label> <br>
        <input type="text" name="categorie"><br>
        <label for="">Prix</label> <br>
        <input type="text" name="prix" ><br>
        <button type="submit" name="ajouter">Ajouter</button>
    </form>
</body>
</html>