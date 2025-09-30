<?php
session_start();
include 'connexion.php';
session_destroy();
header("Location: catalogue.php");
exit();
?>
