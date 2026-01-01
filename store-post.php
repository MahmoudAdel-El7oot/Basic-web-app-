<?php

session_start();

$id= $_SESSION['id'];



if(isset($_POST['submit']))
{
    $title =trim(htmlspecialchars($_POST['title']));
    $body =trim(htmlspecialchars($_POST['body']));

    $errors=[];

    // validation

    // title --> not null | less than  255

    if(empty($title))
    {
          $errors[] ="title is required";
    }elseif(! is_string($title))
    {
        $errors[]= "title must be string";
    }elseif(strlen($title) > 255)
    {
        $errors[]="title must be less than 255";
    }

    
    // body --> not null 

    if(empty($body))
    {
        $errors[]= "body is required";
    }

    if(count($errors) != 0)
    {
        $_SESSION['errors'] = $errors;
        header("location: create-post.php");
        
    }else
    {
           $connect = mysqli_connect("127.0.0.1","root","","blog");
           $query = "INSERT INTO posts(title,body,user_id) VALUES('$title','$body',$id)";
           $result = mysqli_query($connect,$query);

           if($result == 1)
             {
                  header("location: index.php");

             }
    }




}else
{
    header("location: index.php");
}

?>