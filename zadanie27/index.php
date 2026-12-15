<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header></header>
    <div class="container">

        <div id="left-bar">
            <h1>Dodaj zwierzaka</h1>
            <form method="POST">
                <label>imie</label> <br>
                <input type="text" name="imie"></input> <br>
                <label>gatunek</label> <br>
                <input type="text" name="gatunek"></input> <br>
                <label>wiek</label> <br>
                <input type="number" name="wiek"></input> <br>
                <label>opis</label> <br>
                <input type="text" name="opis"></input> <br>
                <label>adoptowany</label> <br>
                <input type="text" name="adoptowany"></input> <br>
                <input type="submit" value="Prześlij ">
            </form>
        <?php
            require_once "db_connect.php";

            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $imie = $_POST["imie"];
                $gatunek = $_POST["gatunek"];
                $wiek = $_POST["wiek"];
                $opis = $_POST["opis"];
                $adoptowany = $_POST["adoptowany"];

                $sql = "INSERT INTO zwierza (imie, gatunek, wiek, opis, adoptowany) 
            VALUES (?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                if (!$stmt) {
                    die("Błąd zapytania: " . mysqli_error($conn));
                }

                mysqli_stmt_bind_param($stmt, "ssisi", $imie, $gatunek, $wiek, $opis, $adoptowany);

                if (mysqli_execute($stmt)) {
                    if (mysqli_stmt_affected_rows($stmt) > 0) {
                        echo "Dodano zwierzaka " . htmlspecialchars($imie);
                    }
                } else {
                    echo "Wystąpił błąd: " . mysqli_stmt_error($stmt);
                }
            }

        ?>
        </div>

        <div id="right-bar">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Id</th>
                <th>Imie</th>
                <th>Gatunek</th>
                <th>Wiek</th>
                <th>Opis</th>
                <th>Adoptowany</th>
            </tr>
            <?php 
            $wynik = mysqli_query($conn, "SELECT * FROM zwierza ORDER BY id ASC");
            while ($zwierze = mysqli_fetch_assoc($wynik)): ?>
                <tr>
                    <td><?= htmlspecialchars($zwierze["id"]) ?></td>
                    <td><?= htmlspecialchars($zwierze["imie"]) ?></td>
                    <td><?= htmlspecialchars($zwierze["gatunek"]) ?></td>
                    <td><?= htmlspecialchars($zwierze["wiek"]) ?></td>
                    <td><?= htmlspecialchars($zwierze["opis"]) ?></td>
                    <td><?= htmlspecialchars($zwierze["adoptowany"]) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

    </div>
            </div>
            <footer></footer>
    
    
</body>
</html>