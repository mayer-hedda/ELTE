<?php
/* =====================================================================
 *  MINTA: KERESZTTÁBLA (pivot)  –  2022-23 "Szaloncukrok", 2020-21 "Félévzárás"
 * =====================================================================
 *  Részfeladatok:
 *   a) fejléc = egyik mező KÜLÖNBÖZŐ értékei      → unique_values()
 *   b) sorok első cellája = másik mező értékei     → unique_values()
 *   c) betűrend                                    → unique_values rendez
 *   d) cellába az összetartozó érték               → pivot()
 *   e) legkisebb / legnagyobb kap stílusosztályt   → min/max + összehasonlítás
 *   f) utolsó oszlop: soronkénti átlag             → avg
 *   +) "N / M" formátum (pl. pontozatlan / összes) → saját függvény cellánként
 * ===================================================================== */
require_once __DIR__ . '/../lib/array_helpers.php';

$shop = [
    ['brand' => 'Szerencsi', 'type' => 'Zselés',    'price' => 2490],
    ['brand' => 'Szerencsi', 'type' => 'Kókuszos',  'price' => 2690],
    ['brand' => 'Stühmer',   'type' => 'Zselés',    'price' => 3190],
    ['brand' => 'Stühmer',   'type' => 'Marcipános','price' => 3990],
    ['brand' => 'Boci',      'type' => 'Kókuszos',  'price' => 1990],
];

$types  = unique_values($shop, 'type');      // oszlopok (rendezve)
$brands = unique_values($shop, 'brand');     // sorok (rendezve)
$table  = pivot($shop, 'brand', 'type', 'price');   // $table[brand][type] = ár
$min    = min_by($shop, 'price');
$max    = max_by($shop, 'price');

/* Cellánkénti logika külön függvényben (a ZH is ezt javasolja).
 * Példa "N / M"-re: hány rekord van null pontszámmal / összesen
 */
function cell_n_per_m(array $list, string $teacher, string $type): string {
    $mine = array_filter($list, fn($r) => $r['teacher'] === $teacher && $r['type'] === $type);
    $unscored = array_filter($mine, fn($r) => $r['points'] === null);
    return count($unscored) . ' / ' . count($mine);
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Kereszttábla</title>
    <style>
        td, th { border: 1px solid #aaa; padding: 4px 8px; }
        .lowest  { background: lightgreen; }
        .largest { background: salmon; }
    </style>
</head>
<body>
<table>
    <tr>
        <th></th>                                  <!-- bal felső üres cella -->
        <?php foreach ($types as $t): ?>
            <th><?= e($t) ?></th>
        <?php endforeach ?>
        <th>Átlag</th>
    </tr>
    <?php foreach ($brands as $b): ?>
        <tr>
            <th><?= e($b) ?></th>
            <?php foreach ($types as $t): ?>
                <?php
                    $price = $table[$b][$t] ?? null;   // nincs ilyen kombináció → null
                    $class = '';
                    if ($price === $min) $class = 'lowest';
                    if ($price === $max) $class = 'largest';
                ?>
                <td class="<?= $class ?>"><?= $price ?? '' ?></td>
            <?php endforeach ?>
            <!-- soronkénti átlag: a $table[$b] tömb értékeiből -->
            <td><?= round(array_sum($table[$b]) / count($table[$b]), 2) ?></td>
        </tr>
    <?php endforeach ?>
</table>
</body>
</html>
