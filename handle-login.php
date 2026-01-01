<?php 
session_start();

$errors=[];


if(isset($_POST['submit']))
{
    $email =trim(htmlspecialchars($_POST['email']));
    $password= $_POST['password'];

    //validate email

    if(! filter_var($email , FILTER_VALIDATE_EMAIL))
{
    $errors[]= "email is not valid" ;
}


if(empty($errors))
{
    //conect db
   $connect = mysqli_connect("127.0.0.1","root","","blog");
   $query="SELECT * FROM users WHERE email='$email'";
   $result=mysqli_query($connect,$query);
   if(mysqli_num_rows($result) != 0)
   {
    $user=mysqli_fetch_assoc($result);
    $passwordHash = $user['password'];
    if(password_verify($password,$passwordHash))
    {
        $_SESSION['sucess']="login successfully";
        $_SESSION['isLogin']=true;
        $_SESSION['id']=$user['id'];
        header("location: index.php");

    }else
    {
        $_SESSION['errorCred']="Credential is not correct";
        header("location: login.php");
    }

   }else
   {
        $_SESSION['errorCred']="Credential is not correct";
        header("location: login.php");

   }
   


}else
{
    $_SESSION['errors']=$errors;
    header("location: login.php");
}





    

}



?>