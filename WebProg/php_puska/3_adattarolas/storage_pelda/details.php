<?php
/* =====================================================================
 *  details.php?id=... – RÉSZLETEK + SZERKESZTÉS (edit oldal minta)
 * =====================================================================
 *   - megjelenítés id alapján (többsoros szöveg: nl2br(htmlspecialchars()))
 *   - szerkesztő űrlap ELŐRE KITÖLTVE a meglévő adatokkal
 *   - mentéskor módosítás, majd átirányítás
 *   Tipp a ZH-ból: az edit oldalt érdemes a new.php másolatából kezdeni.
 * ===================================================================== */
require_once __DIR__ . '/../../lib/storage.php';

$st = new Storage(new JsonIO(__DIR__ . '/ads.json'));
$id = $_GET['id'] ?? '';
$ad = $st->findById($id);

if ($ad === null) {                       // nincs ilyen → vissza a listára
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // csak a módosítható mezőket írjuk felül, a többi (id, created_at) marad
    $ad['title']       = trim($_POST['title'] ?? $ad['title']);
    $ad['description'] = trim($_POST['description'] ?? $ad['description']);
    $st->update($id, $ad);
    header('Location: details.php?id=' . urlencode($id));
    exit();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title><?= htmlspecialchars($ad['title']) ?></title></head>
<body>
<a href="index.php">← Lista</a>
<h1><?= htmlspecialchars($ad['title']) ?></h1>
<!-- nl2br: a sortörésekből <br> lesz; htmlspecialchars ELŐTTE, hogy a HTML ne fusson le -->
<p><?= nl2br(htmlspecialchars($ad['description'])) ?></p>
<p>Feladva: <?= $ad['created_at'] ?>, állapot: <?= $ad['status'] ?></p>

<h2>Szerkesztés</h2>
<form method="post">
    <input name="title" value="<?= htmlspecialchars($ad['title']) ?>"><br>
    <textarea name="description"><?= htmlspecialchars($ad['description']) ?></textarea><br>
    <button>Mentés</button>
</form>
</body>
</html>
