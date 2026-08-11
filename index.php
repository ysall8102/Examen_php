<?php require_once'datas.php' ?> 
  <?php 
   if (isset($_POST['ajouter'])) {
    $nouvelproduit = [
        "nom"       => $_POST['nom'],
        "prix"      => $_POST['prix'],
        "categorie" => $_POST['categorie']
    ];

    
    $_SESSION['produits'][] = $nouvelproduit;

    header("Location: index.php");
    exit();
}
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once'menu.php' ?>
    

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>prix</th>
                <th>Categorie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION["produits"] as $produit): ?>
                <tr>
                    <td> <?=$produit['nom'] ?> </td>
                    <td> <?=$produit['prix'] ?> </td>
                    <td> <?=$produit['categorie'] ?> </td>
                </tr>
                
            <?php endforeach ;?>
        </tbody>
    </table>
</body>
</html>