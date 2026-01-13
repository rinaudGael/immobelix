<?php require('actions/loginActions.php') ?>
<!DOCTYPE html>
<html lang="en">
<?php require('includes/head.php') ?>
<body>
<?php if(isset($errorMsg)) { echo '<p style="color:red;">'.$errorMsg.'</p>'; } ?>

<br><br>
    <form class="container" action="" method="post">
        <div class="mb-3">
            <label for="exampleInputEmail" class="form-label">Pseudo</label>
            <input type="text" name="pseudo" class="form-control">
        </div>
        
        <div class="mb-3">
            <label for="exampleInputEmail" class="form-label">Password</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button type="submit"class="btn btn-primary" name="validate"> S'inscrire</button>
    </form>
</body>
</html>