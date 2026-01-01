<?php
session_start();
$connect=mysqli_connect("127.0.0.1","root","","blog");
$queryE="SELECT email FROM users ";
$resultE=mysqli_query($connect,$queryE);
$emailsDb = mysqli_fetch_all($resultE,MYSQLI_ASSOC);



if(isset($_POST['submit']))
{


$firstName=      trim(htmlspecialchars($_POST['firstName']));
$lastName=       trim(htmlspecialchars($_POST['lastName']));
$email=          trim(htmlspecialchars($_POST['email'])); 
$password=                             $_POST['password'];
$confirmPassword=                      $_POST['conPassword'];

$errorsName=[];
$errorsEmail=[];
$errorsPassword=[];

// validation

// 1- first name

if(empty($firstName))
{
    $errorsName[]="first name is required";
}elseif(strlen($firstName) > 20)
{
    $errorsName[]="first name must be less than 20 ";
}

// 2- last name

if(empty($lastName))
{
    $errorsName[]="last name is required";
}elseif(strlen($lastName) > 20)
{
    $errorsName[]="last name must be less than 20 ";
}

// 3- email 

if(! filter_var($email , FILTER_VALIDATE_EMAIL))
{
    $errorsEmail[]= "email is not valid" ;
}

foreach($emailsDb as $emailDb)
{
    if($email == $emailDb['email'])
    {
        $errorsEmail[]="email is already exist";

    }
}


// 3- password

$regexPass = '/^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*\W)(?!.* ).{10,50}$/';

if(! preg_match($regexPass,$password))
{
    $errorsPassword[]="password must contain :
                     1- at least one capital character
                     2- at least one small character
                     3- at least one spical character
                     4- character between 10 -50 ";

                     
}elseif($password != $confirmPassword)
{
    $errorsPassword[]="Password does not match";
}




// insert into db

if(empty($errorsName) and empty($errorsEmail) and empty($errorsPassword))
{
    $passwordHash= password_hash($password, PASSWORD_DEFAULT);
    $query="INSERT INTO users(firstName,lastName,email,password)
            VALUES('$firstName','$lastName','$email','$passwordHash')";
    $result = mysqli_query($connect,$query);

    if($result == 1)
    {
        $_SESSION['isLogin']=true;

        $queryI="SELECT id FROM users WHERE email='$email'";
        $resultI= mysqli_query($connect,$queryI);
        $id=mysqli_fetch_assoc($resultI);
        $id=$id['id'];




        $_SESSION['id']=$id;

        header("location: index.php");
         
    }
}else
{
    $_SESSION['errorName']=$errorsName;
    $_SESSION['errorEmail']=$errorsEmail;
    $_SESSION['errorPassword']=$errorsPassword;
    header("location: register.php");
}

}else
{
    header("location: register.php");

}





?>