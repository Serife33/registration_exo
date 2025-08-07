<?php

    require_once 'config/database.php'; 
    // var_dump(dbConnexion()); pour tester la connexion avec la page database 

    // on déclare les variables au début
    $errors = []; 
    $message = ""; 
    // récupérer les données en POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "Le formulaire a été soumis avec succès !";
    // Récupère la valeur du champ de formulaire nommé nom envoyé en méthode POST, et stocke-la dans une variable appelée $nom.
    // trim et specialchars est une vérification des données 
        $nom = trim(htmlspecialchars($_POST['nom']) ?? ''); 
        $email = trim(htmlspecialchars($_POST['email']) ?? '');
    // le mot de passe doit etre encrypté c'est pourquoi je ne le  récupère pas en l'état 
        $password = $_POST['password'] ?? ''; 
        $checkPassword = $_POST['checkPassword'] ?? ''; 

        var_dump($nom); 

        //validation des noms : 
        // valide que le champ n'est pas vide 
        if (empty($nom)) {
            $errors [] = "Votre nom n'est pas renseigné";
        // valide avec la fonction strlen si la string est plus de 3 caractères 
        }elseif (strlen($nom) < 3) {
            $errors [] = "min 3 caractères"; 
        // valide avec la fonction strlen si la string est moins de 50 caractères 
        }elseif (strlen($nom) > 55) {
            $errors [] = "max 55 caractères"; 
        }

        //validation email 
        if (empty($email)) {
            $errors [] = "email obligatoire !";
        //si l’adresse e-mail fournie n’est pas valide selon le format standard d’une adresse e-mail, alors 
        }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors [] = "Votre mail ne correspond pas au format classique"; 
        }

        // valide que le champ n'est pas vide 
        if (empty($password)) {
            $errors [] = "password obligatoire"; 
        }elseif (strlen($password) < 3) {
        //normalement on devrait mettre un pattern pour le mot de passe 
            $errors [] = "password trop juste"; 
        //vérifiez que le password et sa vérification sont identiques 
        }elseif ($password !== $checkPassword) {
            $errors [] = "les mots de passe doivent etre identiques"; 
        }

        // var_dump($errors); si je veux controler les erreurs et tester mes conditions 

        if (empty($errors)) {
        //     //logique de traitement en db
            $pdo = dbConnexion();

        //     //vérifier si l'adresse mail est utilisé ou non
        //     // c'est une REQUETE PREPAREE c'est très important pour la sécurité  
            $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ?");

            //la méthode execute de mon objet pdo execute la request préparée 
            $checkEmail->execute([$email]); 
            var_dump('hello'); 
            
            //une condition pour vérifier si je récupère quelque chose 
            if ($checkEmail->rowCount() > 0) {
                $errors[] = "email déjà utilisé"; 
            } else {
                //dans le cas ou tout va bien, email pas utilisé

                //hashage du mdp avec la fonction password_hash

                $hashPassword = password_hash($password, PASSWORD_DEFAULT); 

                var_dump($hashPassword); 

                // //insertion des données en db 
                $insertUser = $pdo->prepare("INSERT INTO users (nom, email, password) VALUES (?, ?, ?)");

                $insertUser->execute([$nom, $email, $hashPassword]); 

                $message = "Super mégacool vous êtes enregistré"; 

            }; 

        }
    }



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <section>
        <form action="" method="post">
            <?php

            foreach ($errors as $error) {
                echo $error; 
            }
            ?>


            <div>
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" placeholder="Votre Nom" require>

                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Votre Email" require>

                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Votre Password" require>

                <label for="checkPassword">Confirmation Password</label>
                <input type="password" name="checkPassword" id="checkPassword" placeholder="Votre Password à nouveau" require>
            </div>
            
            <div class="btn">
                <input type="submit" value="Envoyer">
            </div>
        </form>
    </section>
</body>
</html>