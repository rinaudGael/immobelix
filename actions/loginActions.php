<?php 
    require('actions/database.php');

    if(isset($_POST['validate']))
    {
        if(!empty($_POST['pseudo']) AND !empty($_POST['password']))
        {
            $pseudo = htmlspecialchars($_POST['pseudo']) ;
            $password = htmlspecialchars($_POST['password']) ;

            $checkSiUtilisateurExiste = $bdd->prepare('SELECT * FROM users WHERE pseudo = ?');
            $checkSiUtilisateurExiste->execute(array($pseudo));

            if($checkSiUtilisateurExiste->rowCount() > 0)
            {
                $utilisateurInfo = $checkSiUtilisateurExiste->fetch();
                if(password_verify($password , $utilisateurInfo['mdp']))
                {
                    $_SESSION['auth'] = true;
                    $_SESSION['id'] =$utilisateurInfo['id'];
                    $_SESSION['lastname'] = $utilisateurInfo['nom'];
                    $_SESSION['firstname'] = $utilisateurInfo['prenom'];
                    $_SESSION['pseudo'] = $utilisateurInfo['pseudo'];

                    header('location:index.php');
                }else{
                    $errorMsg = 'Votre mot de passe est incorrect...' ;
                }
            }else{
                $errorMsg = 'Votre pseudo est incorrect...';
            }


        }else{

            $errorMsg = "Veuillez Completer tout les champs..." ;
        }
    }