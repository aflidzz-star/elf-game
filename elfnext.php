<?php
    session_start();
    
    $_SESSION["cooldown"] = $_SESSION["cooldown"] - 1;
    $_SESSION["day"] = $_SESSION["day"] +1;
    $_SESSION["noaccess"] = array(False, False, False);
    if ($_SESSION["day"] > 7) {
        $_SESSION["day"] = 1;
        $_SESSION["week"] = $_SESSION["week"] +1;
    }
    header("Location: elfgame.php");
    die();
?>

