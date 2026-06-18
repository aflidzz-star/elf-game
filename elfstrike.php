<?php
    session_start();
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
                <td style = "width:10%", id ="strike"></td>
                <td style = "width:80%">Strike</td>
                <td style = "width:10%", id ="strike"></td>
            </tr>
            <tr style="height: 75vh; overflow:hidden;", class = "t1n">
                <td style = "width:10%"></td>
                <td style = "width:80%">If you didn&apos;t give your elves the day off yesterday they strike due to poor working conditions!!!</td>
                <td style = "width:10%"></td>
            </tr>
            <tr style="height: 11vh; overflow:hidden;", class = "t3">
                <td style = "width:10%"></td>
                <td style = "width:80%"></td>
                <td style = "width:10%">
                    <a href="elfneededchk.php">
                        <img src="next.gif" alt="Next">
                    </a>]
                </td>
            </tr>
        </table>
    </body>
</html>

