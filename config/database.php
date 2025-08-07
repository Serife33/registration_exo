<?php

// logique de connexion à la database 
// information nécessaire pour se connecter 

// //l'endroit ou est ma database 
// $host = "localhost"; 
// // le nom de la db
// $dbname = "users_db";
// // identifiant de connexion 
// $username = "root"; 
// // mdp de connexion
// $password = ""; //il n'y a pas de mot de passe mais pour tester on peut ajouter un mdp pour faire beuguer
// //port 
// $port = 3306; 
// // encodage 
// $charset = "utf8mb4";  


// Je mets toutes ces infos de connexion dans une fonction pour éviter de la réecrire à cahque fois, c'est la fonction quie crée et renvoie une connexion à la db
function dbConnexion () {
    //transforme mes variables en global, elles sont accessibles partout 
    // global $host, $dbname, $username, $password, $port, $charset;

    try {
        //j'appelle mes global dans une variable
        // mes param de connexion
        $host = "localhost"; 
        $dbname = "users_db";
        $username = "root"; 
        $password = "";
        $port = 3306;
        $charset = "utf8mb4"; 
        $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset;port=$port"; 
        // fait mon objet de connexion 
        $pdo = new PDO($dsn, $username, $password);
        //comment récupérer les exceptions (erreurs)
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //comment me renvoyer les données
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // ce var_dump me permet de vérifier ma connexion à la database, ne pas oublier de lancer la fonction 
        // var_dump($pdo);

        //ajouter un var_dump($DPO) pour vérifier l'affichage 
        //c'est pour renvoyer le contenu des données de la variable et non la variable return $pdo

        return $pdo; 

    } catch (PDOException $e) {
        // c'est pour arreter le code si y'a un beug et ne pas aller plus loin 
        die("Erreur durant la connection à la db: " . $e->getMessage()); 
    }
}
// dbConnexion(); 

// dbConnexion(); pour controler le fonctionnement il faut appeler la fonction 



