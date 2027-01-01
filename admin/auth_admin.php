<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['id_user'])){
    $_SESSION['login_error'] = "Silakan login terlebih dahulu";
    header("Location: ../login.php");
    exit;
}

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ..index.php");
    exit;
}