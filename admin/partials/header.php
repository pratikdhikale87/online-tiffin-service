<?php
require '../partials/header.php';
//cheking the login status
if(!isset($_SESSION['user-id'])){
    header('location:' .ROOT_URL. 'signin.php');
    die();
}
?>

