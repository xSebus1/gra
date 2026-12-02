<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

    <?php
        if (isset($_SESSION["monety"])) {
            $monety = $_SESSION["monety"];
        } else {
            $monety = 0;
            $_SESSION["monety"] = 0;
        }

        if (isset($_SESSION["Upgrades"])) {
            $UpgradesStep = $_SESSION["Upgrades"];
        } else {
            $UpgradesStep = 0;
            $_SESSION["Upgrades"] = [];
        }

    ?>

    <?php

        function getCoinsBoost() {
            $tabel = [2, 4, 3];
            $boost = 0;
            for ($i = 0; $i < 3; $i++) {
                if (in_array($i + 1, $_SESSION["Upgrades"])) {
                    $boost =+ $tabel[$i];
                }
            }

            return $boost;
        }

        function upgradeThis($i) {
            $coinsNeeded = [100, 500, 600];

            if (in_array($i, $_SESSION["Upgrades"])) {
                $notifier = "Masz juz ten upgrade";
            }

            if ($_SESSION["monety"] > $coinsNeeded[$i]) {
                array_push($_SESSION["Upgrades"], $i + 1);
                $_SESSION["monety"] -= $coinsNeeded[$i];
            }
        }    

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['increase_points'])) {
            $relBoost = getCoinsBoost() + 1;
            $_SESSION["monety"] += $relBoost;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ulepsz_p_nav'])) {
            upgradeThis(0);
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ulepsz_p_article'])) {
            upgradeThis(1);
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ulepsz_p_aside'])) {
            upgradeThis(2);
        }

    ?>

    <header>
        <section>
            <p>Twoje punkty: <?php echo htmlspecialchars($monety);$notifier;?></p>
            <form action="index.php" method="POST">
                <label for="increase_points">
                    <button name="increase_points">KLIKNIJ PPM, ABY ZDOBYĆ PUNKTY</button>
                </label>
            </form>
        </section>
        <nav>

            <?php
                if (in_array(1, $_SESSION["Upgrades"])) {
                    echo "<section id='xd'><p>ELEMENT - ZBUDOWANY <br>Bonus do kliknięć: +2</section>";
                } else {
                    echo "
                    <form action='index.php' method='POST' id='form1'>
                        <section id='xd'>
                            <p class='nav_p_not_unlocked'>ULEPSZENIE #1 - NAWIGACJA <br><br>Nie odbłokowałeś tego elementu: <br>Koszt: 100 MONET <br>Bonus do kliknięć: +2
                                <label for='increase_points'>
                                    <button class=ulepsz_p_nav name=ulepsz_p_nav>KLIKNIJ, ABY ZAKUPIĆ</button>
                                </label>
                            </p>
                        </section>
                    </form>";
                }
            ?>
        </nav>
    </header>

    <section class="sekcja-main">
        <?php

            if (in_array(2, $_SESSION["Upgrades"])) {
                echo "<section id='xd'><p>ELEMENT - ZBUDOWANY <br>Bonus do kliknięć: +4</section>";
            } else {
                echo "<section id='xd'><p class='article_p_not_unlocked'>ULEPSZENIE #2 - ARTYKUŁ <br><br>Nie odbłokowałeś tego elementu: <br>Koszt: 500 MONET <br>Bonus do kliknięć: +4</br><form action='index.php' method='POST'><label for='increase_points'><button name=ulepsz_p_article>KLIKNIJ, ABY ZAKUPIĆ</button></p></form></label></section>";
            }

            echo "<br></br>";
            
            if (in_array(3, $_SESSION["Upgrades"])) {
                echo "<section id='xd2'><p>ELEMENT - ZBUDOWANY <br>Bonus do kliknięć: +3</section>";
            } else {
                echo "<section id='xd2'><p class='aside_p_not_unlocked'>ULEPSZENIE #3 - POBOCZNY <br><br>Nie odbłokowałeś tego elementu: <br>Koszt: 600 MONET <br>Bonus do kliknięć: +3</br><form action='index.php' method='POST' class='hold'><label for='increase_points'><button name=ulepsz_p_aside class='button1'>KLIKNIJ, ABY ZAKUPIĆ</button></p></form></label></section>";
            }
        ?>
    </section>

    <section class="empty-handler">
    </section>

    <footer>
        <p><?php 
        if (!empty($notifier)) {
            echo $notifier;
        }
        ?></p>
    </footer>
</body>
</html>
