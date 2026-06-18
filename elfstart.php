<?php
    session_start();
    $_SESSION["day"] = 1;
    $_SESSION["week"] = 1;
    $_SESSION["weeks"] = 3;
    $_SESSION["strike"] = False;
    $_SESSION["lotto"] = False;
    $_SESSION["roll"] = 0;
    $_SESSION["w"] = array("No issues.",
                            "Snow is expected in the woods today. If it does snow, the elves can return from the woods but no trees will be brought back with them.",
                            "A snow drift blocks the path to the woods. Elves can&apos;t get there today.",
                            "A terrible blizzard is expected in the woods. If there is a blizzard, all of your elves in the woods will die.",
                            "Elf flu rumours. If it infects your elves they bring back their trees but can&apos;t work tomorrow.",
                            "An elf-eating Yeti has been spotted in the woods. If he finds your elves there, he will eat them all!");
    $_SESSION["f"] = array("No issues.",
                            "Snow is expected in the forest today. If it does snow, the elves can return from the forest but no trees will be brought back with them.",
                            "No elves can go to the forest today due to a blizzard.",
                            "A terrible blizzard is expected in the forest. If there is a blizzard, all of your elves in the forest will die.",
                            "Elf flu rumours. If it infects your elves they bring back their trees but can&apos;t work tomorrow.",
                            "An elf-eating Yeti has been spotted in the forest. If he finds your elves there, he will eat them all!");
    $_SESSION["m"] = array("No issues.",
                            "Snow is expected in the mountain today. If it does snow, the elves can return from the mountain but no trees will be brought back with them.",
                            "Boulders block the road. Elves can&apos;t get to the mountains today.",
                            "A terrible blizzard is expected in the mountains. If there is a blizzard, all of your elves in the mountains will die.",
                            "Elf flu rumours. If it infects your elves they bring back their trees but can&apos;t work tomorrow.",
                            "An elf-eating Yeti has been spotted on the mountain. If he finds your elves there, he will eat them all!");
    $_SESSION["noaccess"] = array(False, False, False);
    $_SESSION["payouts"][0][0] = 15;
    $_SESSION["payouts"][0][1] = 100;
    $_SESSION["payouts"][0][2] = 1500;
    $_SESSION["payouts"][0][3] = 50000;
    $_SESSION["payouts"][1][0] = 25;
    $_SESSION["payouts"][1][1] = 300;
    $_SESSION["payouts"][1][2] = 7500;
    $_SESSION["payouts"][1][3] = 400000;
    $_SESSION["payouts"][2][0] = 75;
    $_SESSION["payouts"][2][1] = 1500;
    $_SESSION["payouts"][2][2] = 50000;
    $_SESSION["payouts"][2][3] = 5000000;
    $_SESSION["pick"]= array(8,12,20);
    $_SESSION["lotton"] = array(0,0,0,0,0);
    $_SESSION["hire"] = array(50,75,100);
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
                <td style = "width:10%"></td>
                <td style = "width:80%">THE ELF GAME</td>
                <td style = "width:10%"></td>
            </tr>
            <tr  style="height: 6vh; overflow:hidden;", class = "t2">
                <td style = "width:10%"></td>
                <td style = "width:80%">The Rules</td>
                <td style = "width:10%"></td>
            </tr>
            <tr style="height: 22vh; overflow:hidden;", class = "t3">
                <td style = "width:10%"></td>
                <td style = "width:80%">
                    You are starting a new business selling Christmas trees.<br>
                    Your starting workforce is made up of <b>12 elves</b> and available elves must work everyday.<br>
                    You can send your elves to cut down trees in the <b>woods</b>, the <b>forest</b> or the <b>mountain</b>. You don&apos;t need to send all your elves to the same place.<br>
                    Each elf brings back <b>one</b> tree. You can then sell the trees they collect for the following prices:
                </td>
                <td style = "width:10%"></td>
            </tr>
            <tr style="height: 25vh; overflow:hidden;", class = "t3">
                <td style = "width:10%"></td>
                <td style = "width:80%">
                    <table id ="prices">
                        <tr>
                            <th width = 50%>Location of the tree</th>
                            <th width = 50%>Selling price</th>
                        </tr>
                        <tr>
                            <td width = 50%>Woods</th>
                            <td width = 50%>&pound 10</th>
                        </tr>
                        <tr>
                            <td width = 50%>Forest</th>
                            <td width = 50%>&pound 20</th>
                        </tr>
                        <tr>
                            <td width = 50%>Mountain</th>
                            <td width = 50%>&pound 50</th>
                        </tr>
                    </table>
                </td>
                <td style = "width:10%"></td>
            </tr>
            <tr style="height: 17vh; overflow:hidden;", class = "t3">
                <td style = "width:10%"></td>
                <td style = "width:80%">
                    Easy enough right?<br>
                    Unfortunately, there will be many complications along the way, from terrible weather conditions, elf flu and elves striking, to the elf disco, the Yeti and the elf lottery</td>
                <td style = "width:10%"></td>
            </tr>
            <tr style="height: 5vh; overflow:hidden;", class = "t3">
                <td style = "width:10%"></td>
                <td style = "width:80%"><u>Aim to make as much money as you can</u></td>
                <td style = "width:10%"></td>
            </tr>
            <tr style="height: 11vh; overflow:hidden;", class = "t3">
                <td style = "width:10%"></td>
                <td style = "width:80%"></td>
                <td style = "width:10%">
                    <a href="elfgame.php">
                        <img src="next.gif" alt="Next">
                    </a>
                </td>
            </tr>
        </table>
    </body>
</html>

