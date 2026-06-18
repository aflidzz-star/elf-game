<?php
    session_start();

    if ($_SESSION["cooldown"] < 1) {
        $v = mt_rand (0,2);
        if ($v == 0) {
            header("Location: elfhire.php");
            die();
        } else {
            header("Location: elfweather.php");
            die();
        }
    }
    else {
        header("Location: elfweather.php");
        die();
    }
?>
