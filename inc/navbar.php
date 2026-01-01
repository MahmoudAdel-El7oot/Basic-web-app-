<?php
session_start();
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Blog</a>
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">

                    <?php

                if(! isset($_SESSION['isLogin']))
                { ?>
                    <a id="login" class="nav-link" href="login.php">Login</a>

                    <?php  }  ?>

                </li>
                <li class="nav-item">

                    <?php 
                 if(isset($_SESSION['isLogin']))
                     { ?>

                <li >
                    <a id="profile" class="nav-link" href="profile.php">Profile</a>

                </li>
                <a id="logout" class="nav-link" href="logout.php">Logout</a>

                <?php } ?>
            </li>
        </ul>
    </div>
</div>
</nav>

<script></script>