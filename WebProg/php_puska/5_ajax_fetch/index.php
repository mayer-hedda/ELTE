<?php
/* =====================================================================
 *  MINTA: AJAX/fetch + MUNKAMENET  (2020-21 "Helyben fogyasztás", "Építőelemek",
 *  "Goblinkassza", 2020-21 jav. "Értékelőtábla", 2021-22 jav. kérdőív "Refresh")
 * =====================================================================
 *  Szabály a ZH-ból: "Minden adatfeldolgozást szerveroldalon kell végezni,
 *  a művelet sikerességét is a szerver határozza meg, csak a KIÍRÁST
 *  végezd JavaScripttel."
 *
 *  Felépítés:
 *    index.php  – első betöltéskor PHP-val kiírja a munkamenet állapotát
 *    api.php    – fetch-csel hívjuk, módosítja a munkamenetet, JSON-t ad vissza
 *    JS         – gombnyomásra fetch → válasz → DOM frissítés (oldal újratöltése NÉLKÜL)
 * ===================================================================== */
session_start();
$_SESSION['counts'] ??= ['terrace' => 0, 'inside' => 0];   // kezdőérték, ha még nincs
$_SESSION['log']    ??= [];
$c = $_SESSION['counts'];
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>AJAX</title>
<style> td, th { border: 1px solid #aaa; padding: 2px 6px; } #error { color: red; } </style>
</head>
<body>
<p>Terasz: <span id="terrace"><?= $c['terrace'] ?></span>
   <button data-place="terrace" data-delta="1">+1</button>
   <button data-place="terrace" data-delta="-1">-1</button></p>
<p>Beltér: <span id="inside"><?= $c['inside'] ?></span>
   <button data-place="inside" data-delta="1">+1</button>
   <button data-place="inside" data-delta="-1">-1</button></p>
<span id="error"></span>

<h3>Napló</h3>
<table>
    <thead><tr><th>Idő</th><th>Esemény</th><th>Terasz</th><th>Beltér</th></tr></thead>
    <tbody id="log">
        <!-- a már meglévő naplót PHP írja ki első betöltéskor -->
        <?php foreach ($_SESSION['log'] as $l): ?>
            <tr><td><?= $l['time'] ?></td><td><?= htmlspecialchars($l['event']) ?></td><td><?= $l['terrace'] ?></td><td><?= $l['inside'] ?></td></tr>
        <?php endforeach ?>
    </tbody>
</table>

<script>
// Egy eseménykezelő az összes gombra (eseménydelegálás nélkül, egyszerűen)
document.querySelectorAll('button[data-place]').forEach(btn => {
    btn.addEventListener('click', async () => {
        // 1) adat küldése POST-tal (FormData = mintha űrlap lenne → PHP-ban $_POST)
        const fd = new FormData();
        fd.append('place', btn.dataset.place);
        fd.append('delta', btn.dataset.delta);

        const response = await fetch('api.php', { method: 'POST', body: fd });
        const data = await response.json();          // 2) a szerver JSON válasza

        // 3) csak KIÍRÁS – a döntést a szerver hozta
        const errorSpan = document.querySelector('#error');
        if (!data.success) {
            errorSpan.innerText = data.error;
            return;                                  // hibás művelet ne kerüljön a naplóba
        }
        errorSpan.innerText = '';
        document.querySelector('#terrace').innerText = data.counts.terrace;
        document.querySelector('#inside').innerText  = data.counts.inside;

        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${data.log.time}</td><td>${data.log.event}</td>
                        <td>${data.log.terrace}</td><td>${data.log.inside}</td>`;
        document.querySelector('#log').appendChild(tr);
    });
});

/* GET-es változat (pl. "Refresh" gomb):
 *   const data = await (await fetch('api.php?action=stats')).json();
 * JSON body-s változat:
 *   fetch('api.php', { method: 'POST', headers: {'Content-Type': 'application/json'},
 *                      body: JSON.stringify({ place: 'terrace' }) })
 *   → PHP-ban: $in = json_decode(file_get_contents('php://input'), true);
 */
</script>
</body>
</html>
