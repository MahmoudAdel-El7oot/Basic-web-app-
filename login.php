<?php require('inc/navbar.php'); ?>
<?php require('inc/header.php'); ?>

<?php 

if(isset($_SESSION['isLogin']))
{
    header("location: index.php");
}


?>

<?php  
 
 if(isset($_SESSION['errorCred'])){}


?>

<div class="container-fluid pt-4">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="d-flex justify-content-between border-bottom mb-5">
                <div>
                    <h3>Login</h3>
                </div>
                <div>
                    <a href="index.php" class="text-decoration-none">Back</a>
                </div>
            </div>
            <form method="POST" action="handle-login.php">

                <div class="mb-3">

                    <?php  
 
 if(isset($_SESSION['errorCred']))
 { ?>
                    <p style="color: red;">
                        <?php   echo $_SESSION['errorCred']; ?>
                    </p>
                    <?php unset($_SESSION['errorCred']);
 }


?>

                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>

                <?php  

                if(isset($_SESSION['errors']))
                {
                    $errors = $_SESSION['errors'];
                    foreach($errors as $error)
                    { ?>
                <p style="color: red;">
                    <?php     echo $error; ?>

                </p>
                <?php    }

                    unset($_SESSION['errors']);
                }
                
                
                ?>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>

                <button type="submit" class="btn btn-primary" name="submit">Login</button>
            </form>
            <br>
            <p>don't have account
                <a href="register.php">Create New</a>
            </p>
        </div>
    </div>
</div>

<?php require('inc/footer.php'); ?>