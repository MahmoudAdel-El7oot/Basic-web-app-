<?php 
 session_start();

 unset($_SESSION['isLogin']);
 unset($_SESSION['id']);

 header("location: login.php");

 
