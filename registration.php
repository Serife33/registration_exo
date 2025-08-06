<?php
// récupérer les données en POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Le formulaire a été soumis avec succès !";
// Récupère la valeur du champ de formulaire nommé name envoyé en méthode POST, et stocke-la dans une variable appelée $name.
// trim et specialchars est uen vérification des données 
    $name = trim(htmlspecialchars($_POST['name'])); 
    $email = trim(htmlspecialchars($_POST['email']));
// le mot de passe doit etre encrypté c'est pourquoi je ne le  récupère pas en l'état 
    $password = $_POST['password']; 
    $checkPassword = $_POST['checkPassword']; 

    var_dump($_name, $email, $password, $checkPassword); 

    // if (empty($name) || empty($email) || empty($password) || empty(checkPassword)) {
    //     echo "Votre formaulaire est bien reçu"; 
    // }
        
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section>
        <form action="" method="post">
            <div>
                <label for="name">Name</label>
                <input type="text" name="name" id="name" placeholder="Votre Nom" require>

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