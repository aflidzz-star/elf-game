<?php
    session_start();
    $_SESSION["location"] = 2;
    if ($_SESSION["roll"] > 0){
        $r = True;
        $_SESSION["roll"] = 0;
        $v = mt_rand (1,6);
    }
    else { $r = False;}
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
                <td style = "width:10%", id ="tax"></td>
                <td style = "width:80%">Taxes</td>
                <td style = "width:10%", id ="tax"></td>
            </tr>
            <tr style="height: 75vh; overflow:hidden;", class = "t1n">
                <td style = "width:10%"></td>
                <td style = "width:80%">It&apos;s time to pay your taxes.<br>For a roll of 1 pay half your bank balance.<br>For a roll of 4 or 5 pay a quarter.
                </td>
                <td style = "width:10%"></td>
            </tr>
            <tr style="height: 11vh; overflow:hidden;", class = "t3">
                <td style = "width:10%; text-align:right">
                    <?php
                        if($r == False) {
                            echo '<a href="elfroll.php">
                                <img src="dice.gif" alt="Roll">
                            </a>';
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
                <td style = "width:80%"></td>
                <td style = "width:10%">
                    <?php
                        if($r == True) {
                            echo '<a href="elfneededchk.php">
                                <img src="next.gif" alt="Next">
                            </a>';
                        }
                    ?>
                </td>
            </tr>
        </table>
    </body>
</html>

