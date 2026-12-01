
<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteka szkolna</title>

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
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid gray;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #3278a8;
            color: white;
        }

        caption {
            font-size: 20px;
            font-weight: bold;
            padding: 10px;
        }
    </style>
</head>

<body>

    <header>
        <h1>Biblioteka szkolna</h1>
    </header>

    <main>

        <section>
            <h2>Lista książek</h2>

            <?php

                // 1. Połączenie z bazą danych
                $polaczenie = mysqli_connect(
                    "localhost",
                    "root",
                    "",
                    "biblioteka_szkolna"
                );

                // 2. Sprawdzenie połączenia
                if (!$polaczenie) {
                    die("Błąd połączenia z bazą danych");
                }

                // 3. Ustawienie kodowania
                mysqli_set_charset($polaczenie, "utf8mb4");

                // 4. Zapytanie SQL
                $sql = "SELECT * FROM ksiazki";

                // 5. Wykonanie zapytania
                $wynik = mysqli_query($polaczenie, $sql);

                if ($wynik === false) {
                    die("Błąd wykonania zapytania");
                }

                // 6. Początek tabeli
                echo "<table>";

                echo "<caption>
                        Wykaz książek w bibliotece szkolnej
                      </caption>";

                // 7. Nagłówki kolumn
                echo "<tr>";
                echo "<th>ID</th>";
                echo "<th>Tytuł</th>";
                echo "<th>Autor</th>";
                echo "<th>Rok wydania</th>";
                echo "<th>Dostępność</th>";
                echo "</tr>";

                // 8. Pobieranie i wyświetlanie rekordów
                while ($wiersz = mysqli_fetch_assoc($wynik)) {

                    echo "<tr>";

                    echo "<td>" . $wiersz['id'] . "</td>";

                    echo "<td>" . htmlspecialchars($wiersz['tytul']) . "</td>";

                    echo "<td>" . htmlspecialchars($wiersz['autor']) . "</td>";

                    echo "<td>" . $wiersz['rok_wydania'] . "</td>";

                    echo "<td>" . htmlspecialchars($wiersz['dostepnosc']) . "</td>";

                    echo "</tr>";
                }

                // 9. Koniec tabeli
                echo "</table>";

                // 10. Zamknięcie połączenia
                mysqli_close($polaczenie);

            ?>

        </section>

    </main>

    <footer>
        <p>Biblioteka szkolna – PHP i MySQL</p>
    </footer>

</body>
</html>
