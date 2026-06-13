<?php
session_start();

// 1. FELDOLGOZÁS (POST ág)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Megnézzük, melyik formot küldték be (a submit gombok value-ja alapján)
    $muvelet = $_POST["muvelet"] ?? '';
    
    // Az API-nk pontos elérési útja (index.php)
    $apiurl = "http://localhost/oop13_konditerem/public/index.php";
    $param = "";

    if ($muvelet === "kereses") {
        $keres_nev = $_POST["keres_nev"] ?? '';
        $param = "?action=search&keres_nev=" . urlencode($keres_nev);
    } 
    elseif ($muvelet === "mentes") {
        $nev = $_POST["nev"] ?? '';
        $tipus = $_POST["tipus"] ?? '';
        $lejarat = $_POST["lejarat_datum"] ?? '';
        
        // Összefűzzük a regisztrációs adatokat az API-nak
        // Mivel a kontrollered 'keres_nev' kulccsal várja a nevet a store()-ban is, így küldjük el:
        $param = "?action=register&keres_nev=" . urlencode($nev) . "&tipus=" . urlencode($tipus) . "&lejarat_datum=" . urlencode($lejarat);
    }

    // Meghívjuk az API-t a háttérben
    $visszakapott_adat = file_get_contents($apiurl . $param);
    
    // Elmentjük a választ a sessionbe
    $_SESSION["api_valasz"] = json_decode($visszakapott_adat, true);

    // POST-REDIRECT-GET: Újratöltjük az oldalt tiszta GET kéréssel (F5 védelem!)
    header("Location: frontend.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Konditerem Bérlet Nyilvántartás</title>
    <style>
        body { font-family: sans-serif; margin: 30px; background-color: #f4f4f4; }
        .container { display: flex; gap: 50px; }
        .box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        #eredmeny { margin-top: 20px; padding: 15px; background: #e9e9e9; border-radius: 5px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="date"] { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        input[type="submit"] { margin-top: 15px; padding: 10px 15px; background: #28a745; color: white; border: none; cursor: pointer; }
        input[type="submit"].search-btn { background: #007bff; }
    </style>
</head>
<body>

    <h1>🏋️ Ezdőtermi Bérlet Kezelő</h1>

    <div class="container">
        <div class="box">
            <h2>Bérlet Keresése</h2>
            <form action="" method="post">
                <input type="hidden" name="muvelet" value="kereses">
                <label for="keres_nev">Tulajdonos neve:</label>
                <input type="text" name="keres_nev" id="keres_nev" required>
                <input type="submit" class="search-btn" value="Keresés indítása">
            </form>
        </div>

        <div class="box">
            <h2>Új Bérlet Eladása</h2>
            <form action="" method="post">
                <input type="hidden" name="muvelet" value="mentes">
                
                <label for="nev">Vendég neve:</label>
                <input type="text" name="nev" id="nev">

                <label for="tipus">Bérlet típusa:</label>
                <input type="text" name="tipus" id="tipus" placeholder="pl. Havi, 10 alkalmas">

                <label for="lejarat_datum">Lejárati dátum:</label>
                <input type="date" name="lejarat_datum" id="lejarat_datum">

                <input type="submit" value="Bérlet rögzítése">
            </form>
        </div>
    </div>

    <?php if (isset($_SESSION["api_valasz"])): ?>
        <div id="eredmeny">
            <h3>📢 Rendszerüzenet:</h3>
            <?php 
                $tomb = $_SESSION["api_valasz"];
                unset($_SESSION["api_valasz"]); // Azonnal töröljük, hogy ne ragadjon be
                
                if (isset($tomb["hiba"])) {
                    echo "<span style='color:red;'><strong>Hiba:</strong> " . htmlspecialchars($tomb["hiba"]) . "</span>";
                } 
                elseif (isset($tomb["statusz"]) && $tomb["statusz"] !== "sikeres mentés") {
                    echo "<span style='color:orange;'><strong>Figyelem:</strong> " . htmlspecialchars($tomb["statusz"]) . "</span>";
                } 
                elseif (isset($tomb["statusz"]) && $tomb["statusz"] === "sikeres mentés") {
                    echo "<span style='color:green;'><strong>Siker:</strong> " . htmlspecialchars($tomb["statusz"]) . "</span>";
                } 
                else {
                    // Ha nem hiba és nem státusz jött, akkor egy megtalált bérlet adatcsomagja van nálunk!
                    echo "<strong>Vendég neve:</strong> " . htmlspecialchars($tomb["nev"]) . "<br>";
                    echo "<strong>Bérlet típusa:</strong> " . htmlspecialchars($tomb["tipus"]) . "<br>";
                    echo "<strong>Lejárat dátuma:</strong> " . htmlspecialchars($tomb["lejarat_datum"]);
                }
            ?>
        </div>
    <?php endif; ?>

</body>
</html>