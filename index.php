<?php require('inc/navbar.php'); ?>
<?php require('inc/header.php'); ?>

<?php
 if(! isset($_SESSION['isLogin']))
 {
    header("location: login.php");
 }

?>

<?php 

$id = $_SESSION['id'];

$connect= mysqli_connect("127.0.0.1","root","","blog");
$queryUser ="SELECT firstName,lastName,email FROM users WHERE id=$id";
$resultUser=mysqli_query($connect,$queryUser);
$user=mysqli_fetch_assoc($resultUser);
$firstName = $user['firstName']; 

?>

<h4 style="margin-left: 30px;">
    <?php  echo "Hello $firstName,"  ?>
</h4>

<?php


$query ="SELECT title,created_at,id FROM posts WHERE user_id=$id";
$result=mysqli_query($connect,$query);
$posts= mysqli_fetch_all($result,MYSQLI_ASSOC);

?>

<div class="container-fluid pt-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="d-flex justify-content-between border-bottom mb-5">
                <div>
                    <h3>All posts</h3>
                </div>
                <div>
                    <a href="create-post.php" class="btn btn-sm btn-success">Add new post</a>
                </div>
            </div>
            <?php
            if(isset($_SESSION['success']))
            { ?>

            <div class="alert alert-success">
                <?php  
   echo $_SESSION['success'];
   unset($_SESSION['success']);
   
   ?>
            </div>

            <?php  }


            ?>

            <?php
            if(isset($_SESSION['err']))
            { ?>

            <div class="alert alert-danger">
                <?php  
   echo $_SESSION['err'];
   unset($_SESSION['err']);
   
   ?>
            </div>

            <?php  }


            ?>

            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Published At</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($posts as $post){ ?>
                    <tr>
                        <td><?php echo $post["title"];  ?></td>
                        <td><?php echo $post["created_at"];  ?></td>
                        <td>
                            <a
                                href="show-post.php?id=<?php echo $post['id'] ?>"
                                class="btn btn-sm btn-primary">Show</a>
                            <a
                                href="edit-post.php?id=<?php echo $post['id'] ?>"
                                class="btn btn-sm btn-secondary">Edit</a>
                            <a
                                href="delete-post.php?id=<?php echo $post['id'] ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('do you really want to delete post?')">Delete</a>
                        </td>
                    </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require('inc/footer.php'); ?>