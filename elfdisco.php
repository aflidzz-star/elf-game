<?php
    session_start();
    if ($_SESSION["week"] == 1) { $cost = 10;}
    elseif ($_SESSION["week"] == 2) { $cost = 20;}
    else { $cost = 40;}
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
                <td style = "width:10%", id ="discoball"></td>
                <td style = "width:80%">ELF DISCO</td>
                <td style = "width:10%", id ="discoball"></td>
            </tr>
            <tr style="height: 75vh; overflow:hidden;", class = "t1n">
                <td style = "width:10%"></td>
                <td style = "width:80%">
                    <?php
                        echo "We all know how elves love to boogie to their favourite Christmas tunes.<br>Those elves who get to go to the disco will be so happy they will bring back two trees today.<br><br>Cost per elf &pound$cost";
                    ?>
                </td>
                <td style = "width:10%"></td>
            </tr>
            <tr style="height: 11vh; overflow:hidden;", class = "t3">
                <td style = "width:10%"></td>
                <td style = "width:80%"></td>
                <td style = "width:10%">
                    <a href="elfneededchk.php">
                        <img src="next.gif" alt="Next">
                    </a>
                </td>
            </tr>
        </table>
    </body>
</html>

