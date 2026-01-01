<?php

session_start();

if(! isset($_SESSION['isLogin']))
{
    header("location: login.php");
}

?>

<?php

$id=$_SESSION['id'];

$connect=mysqli_connect("127.0.0.1","root","","blog");
$query="SELECT firstName,lastName,email,created_at FROM users WHERE id=$id";
$result=mysqli_query($connect,$query);
$user=mysqli_fetch_assoc($result);


?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Profile</title>
        <link rel="stylesheet" type="text/css" href="css/profile.css">
        <link
            rel='stylesheet'
            href='https://netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css'>
    </head>
    <body>

        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">Blog</a>
            </nav>

            <div class="container bootstrap snippets bootdey">
                <div class="panel-body inf-content">
                    <div class="row">
                        <div class="col-md-4">
                            <img
                                alt=""
                                style="width:600px;"
                                title=""
                                class="img-circle img-thumbnail isTooltip"
                                src="https://bootdey.com/img/Content/avatar/avatar7.png"
                                data-original-title="Usuario">
                            <ul title="Ratings" class="list-inline ratings text-center">
                                <li>
                                    <a href="#">
                                        <span class="glyphicon glyphicon-star"></span></a>
                                </li>
                                <li>
                                    <a href="#">
                                        <span class="glyphicon glyphicon-star"></span></a>
                                </li>
                                <li>
                                    <a href="#">
                                        <span class="glyphicon glyphicon-star"></span></a>
                                </li>
                                <li>
                                    <a href="#">
                                        <span class="glyphicon glyphicon-star"></span></a>
                                </li>
                                <li>
                                    <a href="#">
                                        <span class="glyphicon glyphicon-star"></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <strong>Information</strong><br>
                            <div class="table-responsive">
                                <table class="table table-user-information">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <strong>
                                                    <span class="glyphicon glyphicon-asterisk text-primary"></span>
                                                    Identificacion
                                                </strong>
                                            </td>
                                            <td class="text-primary"></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>
                                                    <span class="glyphicon glyphicon-user  text-primary"></span>
                                                    First Name
                                                </strong>
                                            </td>
                                            <td class="text-primary">
                                                <?php echo $user['firstName'] ;?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>
                                                    <span class="glyphicon glyphicon-cloud text-primary"></span>
                                                    Last Name
                                                </strong>
                                            </td>
                                            <td class="text-primary">
                                                <?php echo $user['lastName'] ;?>

                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <strong>
                                                    <span class="glyphicon glyphicon-bookmark text-primary"></span>
                                                    Username
                                                </strong>
                                            </td>
                                            <td class="text-primary"></td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <strong>
                                                    <span class="glyphicon glyphicon-eye-open text-primary"></span>
                                                    Role
                                                </strong>
                                            </td>
                                            <td class="text-primary"></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>
                                                    <span class="glyphicon glyphicon-envelope text-primary"></span>
                                                    Email
                                                </strong>
                                            </td>
                                            <td class="text-primary">
                                                <?php echo $user['email'] ;?>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>
                                                    <span class="glyphicon glyphicon-calendar text-primary"></span>
                                                    created
                                                </strong>
                                            </td>
                                            <td class="text-primary">
                                                <?php echo $user['created_at'] ;?>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <strong>
                                                    <span class="glyphicon glyphicon-calendar text-primary"></span>
                                                    Modified
                                                </strong>
                                            </td>
                                            <td class="text-primary"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script
                src='https://netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js'></script>

        </body>
    </html>