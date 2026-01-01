<?php
session_start();

require_once("inc/header.php");



if(isset($_SESSION['isLogin']))
{
    header("location: index.php");
}








?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">

</head>
<body>



<!------ Include the above in your HEAD tag ---------->

<div class="container">
	<div class="row">
		 
        
        <form class="form-horizontal" action="handel-register.php" method="POST">
<fieldset>

<!-- Form Name -->
<legend style="margin-top: 20px;">Register Here</legend>

<!-- Text input-->
<div class="form-group">
   
  <label class="col-md-4 control-label" for="textinput">First Name</label>  
  <div class="col-md-4">

  <?php 
        if(isset($_SESSION['errorName']))
       {
           $errorsName = $_SESSION['errorName'];
           foreach($errorsName as $errorName)
             {  ?>
                 <p style="color: red;">
                 <?php echo $errorName; ?>
                </p>
            <?php  }

        unset($_SESSION['errorName']);

    } 
    
     ?>

  <input id="textinput" name="firstName" placeholder="Insert your First Name" class="form-control input-md" required="" type="text">
  <span class="help-block"> </span>  
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Last Name</label>  
  <div class="col-md-4">
  <input id="textinput" name="lastName" placeholder="Insert your Last Name" class="form-control input-md" required="" type="text">
  <span class="help-block"> </span>  
  </div>
</div>

<!-- Text input-->
<div class="form-group">




  <label class="col-md-4 control-label" for="textinput">Email</label>  
  <div class="col-md-4">

  <?php 
        if(isset($_SESSION['errorEmail']))
       {
           $errorsEmail = $_SESSION['errorEmail'];
           foreach($errorsEmail as $errorEmail)
             {  ?>
                 <p style="color: red;">
                 <?php echo $errorEmail; ?>
                </p>
            <?php  }

        unset($_SESSION['errorEmail']);

    } 
    
     ?>

  <input id="textinput" name="email" placeholder="Insert your Email" class="form-control input-md" required="" type="email">
  <span class="help-block"> </span>  
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Password</label>  
  <div class="col-md-4">
  <input id="textinput" name="password" placeholder="Insert your Password" class="form-control input-md" required="" type="password">
  <span class="help-block"> </span>  
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Confirm Password</label>  
  <div class="col-md-4">
  <input id="textinput" name="conPassword" placeholder="Confirm your Password" class="form-control input-md" required="" type="password">
  <span class="help-block"> </span>  

  <?php 
        if(isset($_SESSION['errorPassword']))
       {
           $errorsPassword = $_SESSION['errorPassword'];
           foreach($errorsPassword as $errorPassword)
             {  ?>
                 <p style="color: red;">
                 <?php echo $errorPassword; ?>
                </p>
            <?php  }

        unset($_SESSION['errorPassword']);

    } 
    
     ?>



  </div>
</div>

<!-- Button -->
<div class="form-group">
  <label class="col-md-4 control-label" for="singlebutton"> </label>
  <div class="col-md-4">
    <button id="singlebutton" name="submit" class="btn btn-primary">Submit</button>
  </div>
</div>

</fieldset>
</form>

	</div>
    <p style="margin-left: 390px;">I already have an account <a href="login.php">login</a></p>
   
</div>


<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>

</body>
</html>

<?php

require_once("inc/footer.php");


?>