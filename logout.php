<?php 

    require 'config/functions.php';

    if(isset($_SESSION['loggedIn'])){
        logoutSession();
        redirect('index.php','Logged Out Successfully!');
    }
?>