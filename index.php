<?php
// Page d'accueil par défaut : on redirige vers le login
session_start();
header('Location: login.php');
exit;
