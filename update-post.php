<?php
session_start();

if(isset($_POST['submit']))
{
    $id = $_POST['id'];
    $title =htmlspecialchars(trim($_POST['title']));
    $body =htmlspecialchars(trim($_POST['body']));

    $error_1=[];

    if(empty($title))
    {
          $error_1[] ="title is required";
    }elseif(! is_string($title))
    {
        $error_1[]= "title must be string";
    }elseif(strlen($title) > 255)
    {
        $error_1[]="title must be less than 255";
    }

    
    // body --> not null 

    if(empty($body))
    {
        $error_1[]= "body is required";
    }

    if(count($error_1) != 0)
    {
        $_SESSION['errors'] = $error_1;
        header("location: edit-post.php?id=$id");
        
    }else
    {
        $connect = mysqli_connect("127.0.0.1","root","","blog");
        $query="UPDATE posts SET title='$title', body='$body' WHERE id =$id";
       $result= mysqli_query($connect,$query);
     
       if($result == true)
       {
         header("location: index.php");
       }
     
    }








   

}



?>