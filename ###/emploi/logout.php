<?php
// logout.php
session_start();

// Détruire toutes les données de la session
session_unset();
session_destroy();

// Rediriger vers index.php
header("Location: index.php");
exit;
?>