<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php' ?>
<?php require('actions/database.php') ?>
<?php require('actions/signupAction.php') ?>
<body>
    <?php
        if(isset($errorMsg)){ echo '<p>'.$errorMsg.'</p>';};
     ?>
    <br><br>
    <form class="container" action="" method="post">
        <div class="mb-3">
            <label for="exampleInputEmail" class="form-label">Pseudo</label>
            <input type="text" name="pseudo" class="form-control">
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail" class="form-label">Nom</label>
            <input type="text" name="lastname" class="form-control">
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail" class="form-label">Prenom</label>
            <input type="text" name="firstname" class="form-control">
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail" class="form-label">Password</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button type="submit"class="btn btn-primary" name="validate"> S'inscrire</button>
    </form>
</body>
</html>