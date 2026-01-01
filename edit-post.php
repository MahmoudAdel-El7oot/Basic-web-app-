<?php require('inc/navbar.php'); ?>
<?php require('inc/header.php'); ?>

<?php   

$user_id = $_SESSION['id'];

if(isset($_GET['id']))
{
    $id = $_GET['id'];
    if(is_numeric($id))
    {
         $connect = mysqli_connect("127.0.0.1","root","","blog");
         $query="SELECT title,body,user_id FROM posts where id=$id";
         $result=mysqli_query($connect,$query);

         if(mysqli_num_rows($result) != 0)
         {

            $post = mysqli_fetch_assoc($result);

         if($user_id != $post['user_id'])
    {
        unset($post);
    }

         }


         


         
    }else
    {
        
    }

    

}





?>

<?php

if(isset($post)){?>

<div class="container-fluid pt-4">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="d-flex justify-content-between border-bottom mb-5">
                <div>
                    <h3>Edit post</h3>
                </div>
                <div>
                    <a href="index.php" class="text-decoration-none">Back</a>
                </div>
            </div>

            <?php    

            if(isset($_SESSION['errors']))
            {
                $error_1 = $_SESSION['errors'];
            

            foreach($error_1 as $error)
            {

             ?>

            <div class="alert alert-danger">
                <?php   echo $error ;  ?>
            </div>

            <?php  } unset($_SESSION['errors']);} ?>

            <form method="POST" action="update-post.php">

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input
                        type="text"
                        class="form-control"
                        id="title"
                        name="title"
                        value="<?php echo $post['title'];  ?>">
                </div>

                <div class="mb-3">
                    <label for="body" class="form-label">Body</label>
                    <textarea class="form-control" id="body" name="body" rows="5"><?php echo $post['body'];  ?></textarea>
                </div>
                <input type="hidden" name="id" value="<?php echo $id ?>">
                <button type="submit" class="btn btn-primary" name="submit">Submit</button>
            </form>
        </div>
    </div>
</div>
<?php }else{echo "<div class='alert alert-danger'>
  <strong>Danger!</strong> ID NOT VALID.
</div>";} ?>

<?php require('inc/footer.php'); ?>