<?php require('inc/navbar.php'); ?>
<?php require('inc/header.php'); ?>


<?php 

$user_id=$_SESSION['id'];

if(isset($_GET['id']))
{
    $id = $_GET['id'];
}else
{
    $id =1;
}

if(is_numeric($id))
{

    $connect= mysqli_connect("127.0.0.1","root","","blog");
    $query= "SELECT title,body,user_id FROM posts WHERE id=$id";
    $result= mysqli_query($connect,$query);
    if(mysqli_num_rows($result) ==0)
    {
        http_response_code(404);
    }else
    {
       $post= mysqli_fetch_assoc($result);

       if($user_id != $post['user_id'])
       {
         unset($post);

       }
    }
}





?>

<div class="container-fluid pt-4">
    <?php  if(isset($post)){ ?>
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="d-flex justify-content-between border-bottom mb-5">
                <div>
                    <h3><?php  echo $post['title'] ; ?></h3>
                </div>
                <div>
                    <a href="index.php" class="text-decoration-none">Back</a>
                </div>
            </div>
            <div>
                <?php  echo $post['body'] ; ?>
            </div>
        </div>
    </div>
<?php }else{echo "post not found";} ?>
</div>

<?php require('inc/footer.php'); ?>