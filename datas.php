<?php
session_start();

$produits =[
    ["nom"=>"Clavier Logitech","prix"=>4500,"categorie"=>"Informatique"],
    ["nom"=>"Souris Microsoft","prix"=>2500,"categorie"=>"Informatique"],
    ["nom"=>"Stylo Bic","prix"=>500,"categorie"=>"Fournitures"],

];
if (!isset($_SESSION["produits"])) {
    $_SESSION["produits"]=$produits;
}



?>
