<?php

session_start();
$user_id=$_SESSION['id'];

if(isset($_GET['id']))
{
    $id = $_GET['id'];
    if(is_numeric($id))
    {
        $connect = mysqli_connect("127.0.0.1","root","","blog");
        $queryT="SELECT user_id FROM posts WHERE id=$id";
        $resultU=mysqli_query($connect,$queryT);
        $check= mysqli_fetch_assoc($resultU);

        if($user_id == $check['user_id'])
        {
            $query = "DELETE FROM posts WHERE id = $id and user_id=$user_id";
            $result = mysqli_query($connect,$query);
    
            if($result == true)
            {
                $_SESSION['success'] = "post successfully deleted";
                header("location: index.php");
            }

        }else
        {
            $_SESSION['err'] = "you are not authorized";
            header("location: index.php");
            http_response_code(401);
            
        }
        





        
      

    }else
    {
        http_response_code(403);
    }
}else
{
   header("location: index.php");
    
}

?>
