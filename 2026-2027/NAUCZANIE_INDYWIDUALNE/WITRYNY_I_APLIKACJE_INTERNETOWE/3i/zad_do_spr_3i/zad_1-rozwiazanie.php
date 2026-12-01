
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listy w PHP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            margin: 0;
        }

        header, footer {
            background-color: #205782;
            color: white;
            text-align: center;
            padding: 20px;
        }

        main {
            padding: 20px;
        }

        section {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #bfd6e6;
        }
    </style>
</head>

<body>

    <header>
        <h1>Listy w PHP</h1>
    </header>

    <main>

        <section>
            <h2>Języki programowania</h2>

            <?php

                $jezyki = [
                    "PHP",
                    "JavaScript",
                    "Python",
                    "Java",
                    "C++"
                ];

                echo "<ul>";

                foreach ($jezyki as $jezyk) {
                    echo "<li>$jezyk</li>";
                }

                echo "</ul>";

            ?>

        </section>

        <section>
            <h2>Etapy tworzenia strony internetowej</h2>

            <?php

                $etapy = [
                    "Zaplanowanie struktury strony",
                    "Utworzenie dokumentu HTML",
                    "Dodanie stylów CSS",
                    "Dodanie funkcjonalności PHP",
                    "Przetestowanie działania strony"
                ];

                echo "<ol>";

                foreach ($etapy as $etap) {
                    echo "<li>$etap</li>";
                }

                echo "</ol>";

            ?>

        </section>

    </main>

    <footer>
        <p>Ćwiczenia PHP – Listy HTML</p>
    </footer>

</body>
</html>
