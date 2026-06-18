<?php
    session_start();

    if ($_SESSION["lotto"] == True) {
        $_SESSION["lotto"] = False;
        header("Location: elflotto.php");
        die();
    }
    if ($_SESSION["week"] > $_SESSION["weeks"]) {
        header("Location: elfend.php");
        die();
    }
    elseif ($_SESSION["day"] == 1) {
            $_SESSION["dayN"] = "Monday";
            if ($_SESSION["week"] > 1) {
                $r = mt_rand (1,5);
                if ($r > 3) {
                    header("Location: elftaxes.php");
                    die();
                }
                elseif ($r < 3) {
                    header("Location: elfbills.php");
                    die();
                }
                else {
                    header("Location: elfneededchk.php");
                    die();
                }
            }
            else {
                header("Location: elfneededchk.php");
                die();
            }
    }
    elseif ($_SESSION["day"] == 2) {
            $_SESSION["dayN"] = "Tuesday";
            header("Location: elfneededchk.php");
            die();
    }
    elseif ($_SESSION["day"] == 3) {
            $_SESSION["dayN"] = "Wednesday";
            $_SESSION["lotto"] = True;
            $r = mt_rand (1,9);
            if ($r < 3) {
                $_SESSION["strike"] = True;
                header("Location: elfdayoff.php");
                die();
            }
            else {
                header("Location: elfneededchk.php");
                die();
            }
    }
    elseif ($_SESSION["day"] == 4) {
            $_SESSION["dayN"] = "Thursday";
            if ($_SESSION["strike"] == True) {
                $_SESSION["strike"] = False;
                $r = mt_rand (1,8);
                if ($r > 3) {
                    header("Location: elfstrike.php");
                    die();
                }
                else {
                    header("Location: elfneededchk.php");
                    die();
                }
            }
            else {
                header("Location: elfneededchk.php");
                die();
            }
    }
    elseif ($_SESSION["day"] == 5) {
            $_SESSION["dayN"] = "Friday";
            header("Location: elfdisco.php");
            die();
    }
    elseif ($_SESSION["day"] == 6) {
            $_SESSION["dayN"] = "Saturday";
            $_SESSION["lotto"] = True;
            $r = mt_rand (1,8);
            if ($r > 5) {
                header("Location: elftired.php");
                die();
            }
            else {
                header("Location: elfneededchk.php");
                die();
            }
    }
    elseif ($_SESSION["day"] == 7) {
            $_SESSION["dayN"] = "Sunday";
            header("Location: elfneededchk.php");
            die();
    }
?>

