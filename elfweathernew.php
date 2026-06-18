<?php
    session_start();
    $_SESSION["location"] = 1;
    if ($_SESSION["roll"] > 0){
        $r = True;
        $_SESSION["roll"] = 0;
        $v = mt_rand (1,6);
    }
    else {
        $r = False;
        $_SESSION["wd"] = array(False,False,False,False,False,False);
        $_SESSION["fd"] = array(False,False,False,False,False,False);
        $_SESSION["md"] = array(False,False,False,False,False,False);
        $w = $_SESSION["w"];
        $f = $_SESSION["f"];
        $m = $_SESSION["m"];
        if ($_SESSION["day"] == 5) {
            $_SESSION["wt"] = $_SESSION["w"][1];
            setProbs("wd",mt_rand (1,2));
            $_SESSION["ft"] = $_SESSION["f"][1];
            setProbs("fd",mt_rand (2,4));
            $_SESSION["mt"] = $_SESSION["m"][1];
            setProbs("md",mt_rand (4,5));
        }
        else {
            $_SESSION["wt"] = $w[0];
            $v = mt_rand (1,20);
            if ($v == 1) {
                $_SESSION["ft"] = $_SESSION["f"][2];
                $_SESSION["mt"] = $_SESSION["m"][0];
                $_SESSION["noaccess"][1] = True;
            }
            elseif ($v < 11) {
                $_SESSION["mt"] = $_SESSION["m"][2];
                $_SESSION["noaccess"][2] = True;
                $v = mt_rand (1,10);
                if ($v < 3) {
                    $_SESSION["ft"] = $_SESSION["f"][1];
                    setProbs("fd",mt_rand (2,4));
                }
                elseif ($v < 6) {
                    $_SESSION["ft"] = $_SESSION["f"][4];
                    setProbs("fd",mt_rand (3,4));
                }
                else {
                    $_SESSION["ft"] = $_SESSION["f"][3];
                    setProbs("fd",mt_rand (2,4));
                }
            }
            elseif ($v < 17) {
                $_SESSION["mt"] = $_SESSION["m"][1];
                setProbs("md",mt_rand (3,5));
                $v = mt_rand (1,5);
                if ($v < 3) {
                    $_SESSION["ft"] = $_SESSION["f"][2];
                    $_SESSION["noaccess"][1] = True;
                }
                elseif ($v > 4) {
                    $_SESSION["ft"] = $_SESSION["f"][4];
                    setProbs("fd",mt_rand (3,4));
                }
                else {
                    $_SESSION["ft"] = $_SESSION["f"][1];
                    setProbs("fd",mt_rand (2,4));
                }
            }
            else {
                $_SESSION["mt"] = $_SESSION["m"][5];
                setProbs("md",mt_rand (4,5));
                $v = mt_rand (1,4);
                if ($v == 1) {
                    $_SESSION["ft"] = $_SESSION["f"][0];
                }
                elseif ($v == 4) {
                    $_SESSION["ft"] = $_SESSION["f"][5];
                    setProbs("fd",mt_rand (3,4));
                }
                else {
                    $_SESSION["ft"] = $_SESSION["f"][1];
                    setProbs("fd",mt_rand (2,4));
                }
            }
        }
    }
    function setProbs($a, $n) {
        for ($i = 0; $i < $n; $i++) {
            $r = mt_rand (0,5);
            if ($_SESSION[$a][$r] == False) {
                $_SESSION[$a][$r] = True;
            }
            else {
                $i = $i - 1;
            }
        }
    }
?>

<!DOCTYPE html>

<html>

    <head>
        <title>The Elf Game</title>
        <link rel="stylesheet" type="text/css" href="elf.css">
    </head>

    <body>
        <table>
            <tr style="height: 10vh; overflow:hidden;", class = "t1">
                <td style = "width:10%"></td>
                <td style = "width:10%"></td>
                <td style = "width:60%"><?php echo $_SESSION["dayN"];?></td>
                <td style = "width:10%"></td>
                <td style = "width:10%"></td>
            </tr>
            <tr style="height: 6vh; overflow:hidden;", class = "t2">
                <td style = "width:10%"></td>
                <td style = "width:10%"></td>
                <td style = "width:60%">WEATHER REPORT</td>
                <td colspan = "2", style = "width:20%"></td>
            </tr>
            <tr style="height: 23vh; overflow:hidden;", class = "t3">
                <td colspan = "2", style = "width:20%", id ="woods"></td>
                <td style = "width:60%">
                    <?php echo $_SESSION["wt"];?></td>
                <td colspan="2", style = "width:20%">
                    <?php
                        if ($_SESSION["noaccess"][0] == True) { echo '<table id ="diceb">';}
                        else { echo '<table id ="dice">';}
                    ?>
                        <tr>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["wd"][0] == True) {
                                        echo '<img src="1.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["wd"][1] == True) {
                                        echo '<img src="2.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["wd"][2] == True) {
                                        echo '<img src="3.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                        </tr><tr>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["wd"][3] == True) {
                                        echo '<img src="4.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["wd"][4] == True) {
                                        echo '<img src="5.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["wd"][5] == True) {
                                        echo '<img src="6.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr style="height: 23vh; overflow:hidden;", class = "t3">
                <td colspan = "2", style = "width:20%", id ="forest"></td>
                <td style = "width:60%">
                    <?php echo $_SESSION["ft"];?></td>
                <td colspan="2", style = "width:20%">
                    <?php
                        if ($_SESSION["noaccess"][1] == True) { echo '<table id ="diceb">';}
                        else { echo '<table id ="dice">';}
                    ?>
                        <tr>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["fd"][0] == True) {
                                        echo '<img src="1.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["fd"][1] == True) {
                                        echo '<img src="2.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["fd"][2] == True) {
                                        echo '<img src="3.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                        </tr><tr>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["fd"][3] == True) {
                                        echo '<img src="4.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["fd"][4] == True) {
                                        echo '<img src="5.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["fd"][5] == True) {
                                        echo '<img src="6.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr style="height: 23vh; overflow:hidden;", class = "t3">
                <td colspan = "2", style = "width:20%", id ="mountain"></td>
                <td style = "width:60%">
                    <?php echo $_SESSION["mt"];?></td>
                <td colspan="2", style = "width:20%">
                    <?php
                        if ($_SESSION["noaccess"][2] == True) { echo '<table id ="diceb">';}
                        else { echo '<table id ="dice">';}
                    ?>
                        <tr>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["md"][0] == True) {
                                        echo '<img src="1.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["md"][1] == True) {
                                        echo '<img src="2.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["md"][2] == True) {
                                        echo '<img src="3.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                        </tr><tr>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["md"][3] == True) {
                                        echo '<img src="4.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["md"][4] == True) {
                                        echo '<img src="5.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                            <td style="height: 50%; width: 33%; overflow:hidden;">
                                <?php
                                    if($_SESSION["md"][5] == True) {
                                        echo '<img src="6.gif" alt="Roll">';
                                    }
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr style = "height: 11vh; overflow:hidden;", class = "t3">
                <td style = "width:10%; text-align:right">
                    <?php
                        if($r == False) {
                            echo '<a href="elfroll.php">
                                <img src="dice.gif" alt="Roll">
                            </a></div>';
                        }
                        else {
                            $a = '<img src="';
                            $b = "$v.gif";
                            $c = '"alt="Roll">';
                            $d = "$a$b$c";
                            echo $d;
                        }
                    ?>
                </td>
                <td style = "width:10%"></td>
                <td style = "width:60%"></td>
                <td style = "width:10%"></td>
                <td style = "width:10%">
                    <?php
                        if($r == True) {
                            echo '<a href="elfnext.php">
                                <img src="next.gif" alt="Next">
                            </a>';
                        }
                    ?>
                </td>
            </tr>
        </table>
    </body>
</html>

