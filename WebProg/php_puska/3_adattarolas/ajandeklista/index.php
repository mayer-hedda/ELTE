<?php
/* =====================================================================
 *  MINTA: LISTA + ÚJ FELVÉTEL + LINK RÉSZLETEZŐ OLDALRA  (JSON fájl)
 *  2022-23 + 2021-22 "Ajándéklista" (a legtöbbször visszatérő 3. feladat!)
 * =====================================================================
 *  index.php:
 *   a) űrlappal új családtag felvétele (validálni NEM kell)     → add_record + redirect
 *   b) családtagok listája, mindegyik link: member.php?id=...   → foreach + <a href>
 *   h) mellette "kész aktív / összes aktív" számláló            → count + array_filter
 * ===================================================================== */
require_once __DIR__ . '/../../lib/json_store.php';

const MEMBERS = __DIR__ . '/members.json';
const IDEAS   = __DIR__ . '/ideas.json';

// ---- 1) ŰRLAP FELDOLGOZÁS (mindig a kiírás ELŐTT, a redirect miatt) ----
if (isset($_POST['name']) && trim($_POST['name']) !== '') {
    add_record(MEMBERS, ['name' => trim($_POST['name'])]);
    redirect('index.php');                     // PRG: F5 ne küldje be újra
}

// ---- 2) BEOLVASÁS ----
$members = load_json(MEMBERS);
$ideas   = load_json(IDEAS);

// ---- 3) SZÁMOLÁS: családtagonként "kész aktív / összes aktív" ----
function stats(array $ideas, string $memberId): string {
    $active = array_filter($ideas, fn($i) => $i['member'] === $memberId && $i['active']);
    $ready  = array_filter($active, fn($i) => $i['ready']);
    return count($ready) . ' / ' . count($active);
}
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Ajándéklista</title></head>
<body>
<h1>Családtagok</h1>

<form action="" method="post">
    <input name="name" placeholder="Név">
    <button type="submit">Új családtag</button>
</form>

<ul>
    <?php foreach ($members as $id => $m): ?>
        <li>
            <!-- az id-t URL-ben adjuk át → a member.php a $_GET['id']-ból olvassa -->
            <a href="member.php?id=<?= urlencode($id) ?>"><?= htmlspecialchars($m['name']) ?></a>
            (<?= stats($ideas, $id) ?>)
        </li>
    <?php endforeach ?>
</ul>
</body>
</html>
