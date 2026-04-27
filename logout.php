<?php
session_start(); 
session_unset(); 
session_destroy(); 

$_SESSION['logout_message'] = "Has cerrado sesión exitosamente."; 

header("Location: login.html"); 
exit(); 
?>
