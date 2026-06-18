<?php
    session_start();

    $_SESSION["roll"] = $_SESSION["roll"] + 1;
    if ($_SESSION["location"] == 1) {
        header("Location: elfweather.php");
        die();
    }
    elseif ($_SESSION["location"] == 2) {
        header("Location: elftaxes.php");
        die();
    }
    elseif ($_SESSION["location"] == 3) {
        header("Location: elflotto.php");
        die();
    }
?>

