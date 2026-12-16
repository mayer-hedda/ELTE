<?php
/* =====================================================================
 *  MINTA: UGYANEZ A STORAGE OSZTÁLLYAL  (2021-22 jav. "Újrafelhasználási hirdetések",
 *  2020-21 "LEGO nyilvántartás", "Nyomda", 2020-21 jav. "Tanárok órái")
 * =====================================================================
 *   - új hirdetés: + status='active', created_at dátum           → $st->add()
 *   - csak az aktívak listázása                                  → findAll(['status'=>'active'])
 *   - szűrés szövegre (cím VAGY leírás tartalmazza)              → findMany(fn...)
 *   - link a részletekre: details.php?id=..                      → <a href>
 *   - "archivál" link → status='inactive' + redirect             → findById + update
 *   - kép csak ha van URL                                        → if ($ad['url'] !== '')
 *   - két külön lista (pl. nyomtatott / nem nyomtatott)         → két findAll
 * ===================================================================== */
require_once __DIR__ . '/../../lib/storage.php';

$st = new Storage(new JsonIO(__DIR__ . '/ads.json'));

// --- archiválás linkről: index.php?archive=ID ---
if (isset($_GET['archive'])) {
    $ad = $st->findById($_GET['archive']);
    if ($ad) {
        $ad['status'] = 'inactive';
        $st->update($ad['id'], $ad);            // TELJES rekordot kell átadni!
    }
    header('Location: index.php');
    exit();                                     // a Storage __destruct() ekkor is ment
}

// --- új hirdetés ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && trim($_POST['title'] ?? '') !== '') {
    $st->add([
        'title'       => trim($_POST['title']),
        'description' => trim($_POST['description'] ?? ''),
        'url'         => trim($_POST['url'] ?? ''),
        'status'      => 'active',
        'created_at'  => date('Y.m.d. G:i:s'),  // pl. 2024.12.15. 8:05:09
    ]);
    header('Location: index.php');
    exit();
}

// --- listázás + szűrés ---
$filter = trim($_GET['filter'] ?? '');
$ads = $st->findMany(function ($ad) use ($filter) {
    if ($ad['status'] !== 'active') return false;
    if ($filter === '') return true;
    // kis-nagybetű független keresés: stripos (!== false, mert a 0. pozíció is találat!)
    return stripos($ad['title'], $filter) !== false
        || stripos($ad['description'], $filter) !== false;
});
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Hirdetések</title></head>
<body>
<form method="post">
    <input name="title" placeholder="Cím">
    <input name="description" placeholder="Leírás">
    <input name="url" placeholder="Kép URL">
    <button>Hirdetés feladása</button>
</form>

<form method="get">
    <input name="filter" value="<?= htmlspecialchars($filter) ?>">
    <button>Filter</button>
</form>

<ul>
    <?php foreach ($ads as $ad): ?>
        <li>
            <a href="details.php?id=<?= urlencode($ad['id']) ?>"><?= htmlspecialchars($ad['title']) ?></a>
            (<?= $ad['created_at'] ?>)
            <?php if ($ad['url'] !== ''): ?>
                <img src="<?= htmlspecialchars($ad['url']) ?>" width="50" alt="">
            <?php endif ?>
            <a href="index.php?archive=<?= urlencode($ad['id']) ?>">archivál</a>
        </li>
    <?php endforeach ?>
</ul>
</body>
</html>
