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

        $_SESSION["Upgrades"] = [];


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

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['increase_points'])) {
            $relBoost = getCoinsBoost() + 1;
            echo getCoinsBoost();
            $_SESSION["monety"] += $relBoost;
        }

    ?>

    <header>
        <section>
            <p>Twoje punkty: <?php echo htmlspecialchars($monety); ?></p>
            <form action="index.php" method="POST">
                <label for="increase_points">
                    <button name="increase_points">KLIKNIJ PPM, ABY ZDOBYĆ PUNKTY</button>
                </label>
            </form>
        </section>
        <nav>

            <?php
                if (in_array(1, $_SESSION["Upgrades"])) {
                    echo "<p>ELEMENT - ZBUDOWANY <br>Bonus do kliknięć: +2";
                } else {
                    echo "<p class='nav_p_not_unlocked'>ULEPSZENIE #1 - NAWIGACJA <br><br>Nie odbłokowałeś tego elementu: <br>Koszt: 100 MONET <br>Bonus do kliknięć: +2<button class=ulepsz_p_nav>KLIKNIJ, ABY ZAKUPIĆ</button></p>";
                }
            ?>
        </nav>
    </header>

    <section class="sekcja-main">
        <?php
            if (in_array(2, $_SESSION["Upgrades"])) {
                echo "<p>ELEMENT - ZBUDOWANY <br>Bonus do kliknięć: +4";
            } else {
                echo "<p class='article_p_not_unlocked'>ULEPSZENIE #2 - ARTYKUŁ <br><br>Nie odbłokowałeś tego elementu: <br>Koszt: 500 MONET <br>Bonus do kliknięć: +4<button class=ulepsz_p_article>KLIKNIJ, ABY ZAKUPIĆ</button></p>";
            }
            
            if (in_array(3, $_SESSION["Upgrades"])) {
                echo "<p>ELEMENT - ZBUDOWANY <br>Bonus do kliknięć: +3";
            } else {
                echo "<p class='aside_p_not_unlocked'>ULEPSZENIE #3 - POBOCZNY <br><br>Nie odbłokowałeś tego elementu: <br>Koszt: 600 MONET <br>Bonus do kliknięć: +3<button class=ulepsz_p_aside>KLIKNIJ, ABY ZAKUPIĆ</button></p>";
            }
        ?>
    </section>

    <footer>

    </footer>
</body>
</html>