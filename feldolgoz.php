<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Regisztráció Feldolgozása</title>
    <style>
        body {
            background-color: #99f;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .container {
            background-color: white;
            padding: 20px;
            width: 400px;
            margin: 0 auto;
            border-radius: 8px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
        }
        .output-row {
            margin-bottom: 5px;
            font-family: monospace;
            font-size: 16px;
        }
        .helyes { color: green; font-weight: bold; }
        .hibas { color: red; font-weight: bold; }
        .db-msg { margin-top: 20px; font-weight: bold; padding: 10px; border: 1px solid black; }
    </style>
</head>
<body>

<div class="container">
    <h2>Feldolgozás eredménye:</h2>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $email = trim($_POST['email'] ?? '');
        $nev = trim($_POST['nev'] ?? '');
        $jelszo = $_POST['jelszo'] ?? ''; // A jelszót általában nem trim-eljük, mert a szóköz is karakter lehet
        $kor = trim($_POST['kor'] ?? '');
        $nem = $_POST['nem'] ?? '';

        $minden_helyes = true;

        // Regex az e-mailhez a feladatkiírás alapján
        $email_pattern = '/^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/';
        
        // E-mail ellenőrzés
        if ($email === "" || !preg_match($email_pattern, $email)) {
            $email_stat = "<span class='hibas'>Hibás!</span>";
            $minden_helyes = false;
        } else {
            $email_stat = "<span class='helyes'>Helyes</span>";
        }

        // Név ellenőrzés (5-30)
        if ($nev === "" || mb_strlen($nev, 'UTF-8') < 5 || mb_strlen($nev, 'UTF-8') > 30) {
            $nev_stat = "<span class='hibas'>Hibás!</span>";
            $minden_helyes = false;
        } else {
            $nev_stat = "<span class='helyes'>Helyes</span>";
        }

        // Jelszó ellenőrzés (6-12)
        if ($jelszo === "" || mb_strlen($jelszo, 'UTF-8') < 6 || mb_strlen($jelszo, 'UTF-8') > 12) {
            $jelszo_stat = "<span class='hibas'>Hibás!</span>";
            $minden_helyes = false;
        } else {
            $jelszo_stat = "<span class='helyes'>Helyes</span>";
        }

        // Kor ellenőrzés (18-100 numerikus)
        if ($kor === "" || !is_numeric($kor) || $kor < 18 || $kor > 100) {
            $kor_stat = "<span class='hibas'>Hibás!</span>";
            $minden_helyes = false;
        } else {
            $kor_stat = "<span class='helyes'>Helyes</span>";
        }

        // Nem ellenőrzése
        if ($nem !== "Nő" && $nem !== "Férfi") {
            $nem_stat = "<span class='hibas'>Hibás!</span>";
            $minden_helyes = false;
        } else {
            $nem_stat = "<span class='helyes'>Helyes</span>";
        }

        // Adatok kiíratása a feladat szerinti formátumban
        echo "<div class='output-row'>E-mail: " . htmlspecialchars($email) . " " . $email_stat . "</div>";
        echo "<div class='output-row'>Név: " . htmlspecialchars($nev) . " " . $nev_stat . "</div>";
        echo "<div class='output-row'>Jelszó: " . htmlspecialchars($jelszo) . " " . $jelszo_stat . "</div>";
        echo "<div class='output-row'>Kor: " . htmlspecialchars($kor) . " " . $kor_stat . "</div>";
        
        $kijelzett_nem = ($nem === "") ? "-" : $nem;
        echo "<div class='output-row'>Nem: " . htmlspecialchars($kijelzett_nem) . " " . $nem_stat . "</div>";

        // b) rész: Adatbázisba mentés, ha minden helyes
        if ($minden_helyes) {
            // Csatlakozás a 'zh' adatbázishoz
            $conn = mysqli_connect("localhost", "root", "", "zh");
            
            if ($conn) {
                mysqli_set_charset($conn, "utf8");
                
                // Mentés a regisztracio táblába
                $sql = "INSERT INTO regisztracio (email, nev, jelszo, kor, nem) VALUES (?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);
                
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sssis", $email, $nev, $jelszo, $kor, $nem);
                    if (mysqli_stmt_execute($stmt)) {
                        echo "<div class='db-msg' style='background-color:#cfc;'>Sikeres mentés a 'zh' adatbázis 'regisztracio' táblájába!</div>";
                    } else {
                        echo "<div class='db-msg' style='background-color:#fcc;'>Hiba a mentés során: " . mysqli_stmt_error($stmt) . "</div>";
                    }
                    mysqli_stmt_close($stmt);
                }
                mysqli_close($conn);
            } else {
                echo "<div class='db-msg' style='background-color:#fcc;'>Adatbázis csatlakozási hiba: " . mysqli_connect_error() . "</div>";
            }
        } else {
            echo "<div class='db-msg' style='background-color:#fcc;'>Hibás adatok miatt az adatbázisba mentés elmaradt!</div>";
        }

    } else {
        echo "<p>Közvetlen hozzáférés megtagadva.</p>";
    }
    ?>
    <br>
    <a href="index.html">Vissza az űrlapra</a>
</div>

</body>
</html>