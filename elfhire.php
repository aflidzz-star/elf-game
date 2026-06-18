<?php
    session_start();
    $_SESSION["cooldown"] = 3;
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
                <td style = "width:10%", id ="hire"></td>
                <td style = "width:80%">Elf Needed?</td>
                <td style = "width:10%", id ="hire"></td>
            </tr>
            <tr style="height: 75vh; overflow:hidden;", class = "t1n">
                <td style = "width:10%"></td>
                <td style = "width:80%"><?php echo "A large group of elves arrive in town looking for work.<br>Hire as many as you like.<br>Each elf costs &pound"; echo $_SESSION["hire"][mt_rand (0,2)];?></td>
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

