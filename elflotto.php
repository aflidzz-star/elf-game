<?php
    session_start();
    $_SESSION["location"] = 3;
    if ($_SESSION["day"] == 4) { $d = 0;}
    elseif ($_SESSION["week"] == $_SESSION["weeks"]) { $d = 2;}
    else { $d = 1;}
    if ($_SESSION["roll"] > 0) { $_SESSION["lotton"][$_SESSION["roll"]-1] = mt_rand (1,$_SESSION["pick"][$d]);}
    if ($_SESSION["roll"] == 5){
        $r = True;
        $_SESSION["roll"] = 0;
    } else {$r = False;}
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
                <td style = "width:10%", id ="lottop"></td>
                <td style = "width:80%">Elf Lottery Draw</td>
                <td style = "width:10%", id ="lottop"></td>
            </tr>
            <tr><td colspan  = "3", style = "width:100%; vertical-align: top">
                <table id="lottoinfo">
                    <tr style="height: 30vh; overflow:hidden;", class = "t3">
                        <td style = "width:58%">Pick five numbers, you can pick the same number more than once.<br>The order is important<br>Any number you have that is in the same position and is the same value coun'ts as a match<br>Select numbers between 1 and <?php echo $_SESSION["pick"][$d];?> for todays draw.</td>
                        <td style = "width:16%"></td>
                        <td style = "width:26%">
                            <u><b>PAYOUTS</b></u>
                            <?php
                                echo "<br>2 matches &pound;"; echo $_SESSION["payouts"][$d][0];
                                echo "<br>3 matches &pound;"; echo $_SESSION['payouts'][$d][1];
                                echo "<br>4 matches &pound;"; echo $_SESSION['payouts'][$d][2];
                                echo "<br>5 matches &pound;"; echo $_SESSION['payouts'][$d][3];
                            ?>
                        </td>
                    </tr>
                    <tr style="height: 10vh; overflow:hidden;", class = "t1">
                        <td colspan = "3">
                            <?php
                                if ($d == 0) { echo "Midweek Draw";}
                                elseif ($d == 1) { echo "Weekend Draw";}
                                else {echo "Christmas Super Draw";}
                            ?>
                        </td>
                    </tr>
                </table>
                <table id="lotto">
                    <tr style ="height:10vh; overflow:hidden;", class = "t3">
                        <td style = "width:20%; text-align: center; vertical=align:middle">First Number</td>
                        <td style = "width:20%; text-align: center; vertical=align:middle">Second Number</td>
                        <td style = "width:20%; text-align: center; vertical=align:middle">Third Number</td>
                        <td style = "width:20%; text-align: center; vertical=align:middle">Fourth Number</td>
                        <td style = "width:20%; text-align: center; vertical=align:middle">Fifth Number</td>
                    </tr>
                    <tr style = "height:20vh; overflow:hidden;", class = "t1n">
                        <td style = "width:20%; text-align: center;"><?php if($_SESSION["roll"]>0 or $r==True) {echo $_SESSION["lotton"][0];}?> </td>
                        <td style = "width:20%; text-align: center;"><?php if($_SESSION["roll"]>1 or $r==True) {echo $_SESSION["lotton"][1];}?> </td>
                        <td style = "width:20%; text-align: center;"><?php if($_SESSION["roll"]>2 or $r==True) {echo $_SESSION["lotton"][2];}?> </td>
                        <td style = "width:20%; text-align: center;"><?php if($_SESSION["roll"]>3 or $r==True) {echo $_SESSION["lotton"][3];}?> </td>
                        <td style = "width:20%; text-align: center;"><?php if($r==True) {echo $_SESSION["lotton"][4];}?> </td>
                    </tr>
                </table>
           <tr style = "height:11vh; overflow:hidden;", class = "t3">
                <td style = "width:10%; text-align:right">
                    <?php
                        if($r == False) {
                            if ($d == 0) { echo '<a href="elfroll.php"><img src="8Dice.gif" alt="Roll"></a>';}
                            elseif ($d == 1) { echo '<a href="elfroll.php"><img src="12Dice.gif" alt="Roll"></a>';}
                            else {echo '<a href="elfroll.php"><img src="20Dice.gif" alt="Roll"></a>';}
                        }
                    ?>
                </td>
                <td style = "width:80%"></td>
                <td style = "width:10%">
                    <?php
                        if($r == True) {
                            echo '<a href="elfgame.php">
                                <img src="nextn.png" alt="Next">
                            </a>';
                        }
                    ?>
                </td>
            </tr>
        </table>
    </body>
</html>

