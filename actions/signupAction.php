<?php
    require('database.php');

    if(isset($_POST['validate']))
    {
        if(!empty($_POST['pseudo']) && !empty($_POST['lastname']) && !empty($_POST['firstname']) && !empty($_POST['password']))
            {
                $pseudo = htmlspecialchars($_POST['pseudo']) ;
                $lastname = htmlspecialchars($_POST['lastname']);
                $firstname = htmlspecialchars($_POST['firstname']);
                $password = password_hash($_POST['password'],PASSWORD_DEFAULT);

                $siUtilisateurExiste = $bdd->prepare('SELECT pseudo FROM users WHERE pseudo= ?');
                $siUtilisateurExiste->execute(array($pseudo));

                if($siUtilisateurExiste->rowCount()==0)
                {
                    $insertionUtilisateur = $bdd->prepare('INSERT INTO users(pseudo,nom,prenom,mdp) VALUES (?,?,?,?)');
                    $insertionUtilisateur->execute(array($pseudo,$lastname,$firstname,$password));

                    $prendreInfoUtilisateur = $bdd->prepare('SELECT id,pseudo,nom,prenom FROM users WHERE nom = ? AND prenom = ? AND pseudo = ?'  );
                    $prendreInfoUtilisateur->execute(array($lastname,$firstname,$pseudo));
                    
                    $utilisateurInfo = $prendreInfoUtilisateur->fetch(); // fetch : mrecuperer une seule ligne @bdd

                    $_SESSION['auth'] = true ;
                    $_SESSION['id'] = $utilisateurInfo['id'];
                    $_SESSION['lastname'] = $utilisateurInfo['nom'];
                    $_SESSION['firstname'] = $utilisateurInfo['prenom'];
                    $_SESSION['pseudo'] = $utilisateurInfo['pseudo'];

                    header('location: index.php');
                }else{
                    
                    $errorMsg = "L'utilisateur exciste deja..." ;
                }



            }else{
                $errorMsg = "Veuillez Completer tout les champs..." ;
            }
    }