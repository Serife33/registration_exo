<?php
require_once 'config/database.php'; 

$errors = []; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // echo "connexion ok"; 
    
    $email = trim(htmlspecialchars($_POST['email'])) ?? ''; 
    $password = $_POST['password'] ?? '';  

    

    // var_dump($email); 


    if (empty($email)) {
        $errors [] = "email obligatoire !";
    //si l’adresse e-mail fournie n’est pas valide selon le format standard d’une adresse e-mail, alors 
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors [] = "Votre mail ne correspond pas au format classique"; 
    }
    elseif (empty($password)) {
        $errors [] = "password obligatoire !";
    }


    if (empty($errors)) {

        
        $pdo = dbConnexion();  
        $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->execute([$email]); 
        

        if($checkEmail->rowCount() == 0) {
            $errors[] = "identifiant inconnu";
        }else {
           
            $recupPassword = $pdo->prepare("SELECT password FROM users WHERE email = ?");
            $recupPassword->execute([$email]); 
            $data = $recupPassword->fetch();

            $passwordhach = $data['password'];


            // var_dump($password);
            // var_dump($passwordhach);

            if (password_verify($password, $passwordhach)) {
            echo "Vous etes connecté"; 
            }else {
                $errors [] = "Mot de passe incorrect"; 
            }


        }
        
    }
}

?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Login</title>
    <link rel="stylesheet" href="./assets/styleLogin.css">
</head>
<body>
    <section>
        <form action="" method="POST">
            <?php
            foreach ($errors as $error) {
                echo $error; 
            };
            ?>
            <div class="formContainer">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Votre Email" required>

                <label for="password">Mot de Passe</label>
                <input type="password" name="password" id="password" placeholder="Votre mot de passe" required>
            </div>

            <div class="btnLogin">
                <input type="submit" value="Envoyer">
            </div>
        </form>
    </section>
</body>
</html>