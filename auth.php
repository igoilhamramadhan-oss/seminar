<?php
/*
Nama    : Asmoro Nur Husein
NIM     : 250302004
Kelas   : TI-2A
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
