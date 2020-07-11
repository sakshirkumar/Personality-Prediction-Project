<?php   
session_start(); //to ensure you are using same session
session_destroy(); //destroy the session
header("Location: userlogin_view.php"); //to redirect back to "userLogin.html" after logging out
exit();
?>