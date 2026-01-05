<?php

// Exercice 1.1 – Longueur d'une chaîne
$texte = "abcd";
echo strlen($texte);

echo "<br>";
echo "<br>";

// Exercice 1.2 – Mise en majuscules et minuscules
$texte = "abcd";

$texte = strtoupper($texte);
echo $texte;

echo "<br>";

$texte = strtolower($texte);
echo $texte;

echo "<br>";
echo "<br>";

// Exercice 1.3 – Rechercher un mot
$phrase = "plusieur mot dans une phrase";
$findme = "mot";
$result = strpos($phrase, $findme);

if($result === false) {
    echo "La chaîne '$findme' ne se trouve pas dans la chaîne '$phrase'";
}
else {
    echo "La chaine '$findme' a été trouvée dans la chaîne '$phrase'";
    echo " et débute à la position $result";
}

echo "<br>";
echo "<br>";

// Exercice 1.4 – Remplacer un mot
$phrase = "plusieur mot dans une phrase difficile";
$nouvelPhrase = str_replace("difficile", "facile", $phrase);
echo $nouvelPhrase;

echo "<br>";
echo "<br>";

// Exercice 2.1 – Arrondi d’un nombre
$nombre = 3.75;
echo round($nombre) . " est l'arrondi mathématique";
echo "<br>";
echo floor($nombre) . " est l'arrondi inférieur";
echo "<br>";
echo ceil($nombre) . " est l'arrondi supérieur";

echo "<br>";
echo "<br>";

// Exercice 2.2 – Nombre aléatoire
$nombre = rand(1,100);
echo "Nombre affiché " . $nombre;

echo "<br>";
echo "<br>";

// Exercice 2.3 – Formater un prix
$prix = 1234.56;
echo number_format($prix, 2,",", " ");

echo "<br>";
echo "<br>";

// Exercice 3.1 – Tester une variable vide
$valeur = 0;

if(empty($valeur)) {
    echo '$valeur vaut soit 0, vide, ou pas définie du tout';
}

echo "<br>";
echo "<br>";

// Exercice 3.2 – Tester si une variable existe
// $nom = "";

if(isset($nom)) {
    echo "Cette variable existe, donc je peux l'afficher.";
}
else {
    echo "Cette variable n'existe pas.";
}

echo "<br>";
echo "<br>";

// Exercice 3.3 – Forcer un type booléen
$a = 0;
$b = 1;
$c = "";

var_dump(is_bool($a) === true);
var_dump(is_bool($b) === true);
var_dump(is_bool($c) === true);

echo "<br>";
echo "<br>";

// Exercice 4.1 – Compter les éléments
$tableau = ["Pierre", "Paul", "Jacque", "Michel", "Patrick"];

echo count($tableau);

echo "<br>";
echo "<br>";

// Exercice 4.2 – Ajouter et supprimer
$tableau = ["Pierre", "Paul", "Jacque", "Michel", "Patrick"];

array_push($tableau, "Jean");
print_r($tableau);

echo "<br>";

array_pop($tableau);
print_r($tableau);

echo "<br>";
echo "<br>";

// Exercice 4.3 – Trier un tableau
$tableau = ["Pierre", "Paul", "Jacque", "Michel", "Patrick"];
sort($tableau);

echo "<pre>";
print_r($tableau);
echo "<pre>";

// Exercice 4.4 – Rechercher dans un tableau
$tableau = ["Pierre", "Paul", "Jacque", "Michel", "Patrick"];

if(in_array("Marie", $tableau)) {
    echo "got Marie";
}
if(in_array("Michel", $tableau)) {
    echo "got Michel";
}