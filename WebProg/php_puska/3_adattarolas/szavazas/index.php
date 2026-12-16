<?php
/* =====================================================================
 *  MINTA: MENTÉS / LISTA / TÖRLÉS / ÖSSZESÍTÉS / RENDEZÉS
 *  2024-25 "Szavazás" (php-6-vote), 2021-22 jav. "Legkedvesebb óvónéni",
 *  2021-22 "Projektórák", 2024-25 "Országok"
 * =====================================================================
 *   a) új szavazat mentése fájlba, utána vissza a listára  → save.php
 *   b) szavazatok listázása                                 → foreach
 *   c) szavazat törlése (link id-val)                       → delete.php?id=...
 *   d) pontok összeszámolása országonként                   → foreach + +=
 *   e) fellépők listája pontokkal                           → foreach
 *   f) pontok szerint csökkenő sorrend                      → uasort / usort
 * ===================================================================== */
require_once __DIR__ . '/../../lib/json_store.php';

$nations = ['HUN' => 'Hungary', 'AUT' => 'Austria', 'SWE' => 'Sweden', 'ITA' => 'Italy'];
$labels  = [12 => 'Legjobb', 8 => 'Nagyon jó', 5 => 'Jó'];

$votes = load_json(__DIR__ . '/votes.json');       // id => ['nation'=>'HUN', 'vote'=>12]

// d) összesítés: minden ország 0-ról indul, majd minden szavazat hozzáad
$points = array_fill_keys(array_keys($nations), 0);  // ['HUN'=>0, 'AUT'=>0, ...]
foreach ($votes as $v) {
    $points[$v['nation']] += (int)$v['vote'];
}
// f) csökkenő rendezés, kulcs (országkód) megtartásával
arsort($points);
/* ha rekordok listája van:  usort($list, fn($a, $b) => $b['points'] <=> $a['points']);
 * gyakoriság (pl. hány csoport szavazott X-re):  array_count_values(array_column($groups, 'vote'))
 */
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Szavazás</title></head>
<body>
<form method="post" action="save.php">
    <select name="nation">
        <?php foreach ($nations as $code => $name): ?>
            <option value="<?= $code ?>"><?= $name ?></option>
        <?php endforeach ?>
    </select>
    <select name="vote">
        <?php foreach ($labels as $pt => $label): ?>
            <option value="<?= $pt ?>"><?= $label ?></option>
        <?php endforeach ?>
    </select>
    <button type="submit">Küldés</button>
</form>

<h2>Leadott szavazatok</h2>
<?php foreach ($votes as $id => $v): ?>
    <div class="vote-card">
        <?= $nations[$v['nation']] ?? $v['nation'] ?> +<?= (int)$v['vote'] ?> pont
        <a class="delete" href="delete.php?id=<?= urlencode($id) ?>">🗑️</a>
    </div>
<?php endforeach ?>

<h2>Fellépők</h2>
<?php foreach ($points as $code => $p): ?>
    <div class="vote-card"><?= $nations[$code] ?> – <?= $p ?></div>
<?php endforeach ?>
</body>
</html>
