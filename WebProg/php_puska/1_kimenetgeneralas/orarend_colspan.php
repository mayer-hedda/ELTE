<?php
/* =====================================================================
 *  MINTA: ÖSSZEVONT CELLÁK EGY SORBAN (colspan)
 *  2021-22 "Projektmenedzsment", 2020-21 "Időbeosztás" (goblinok)
 * =====================================================================
 *  Adat:  'tasks' => [11 => 3]  jelentése: 11:00-tól 3 órán át dolgozik.
 *  Pszeudokód a ZH-ból:
 *     i := 9; amíg i < 17: ha van i-kor kezdődő → <td colspan=hossz>, i += hossz
 *                           különben            → <td></td>,          i += 1
 *  → ez a merged_row() függvény (lib/array_helpers.php)
 * ===================================================================== */
require_once __DIR__ . '/../lib/array_helpers.php';

$data = [
    ['name' => 'Anna', 'color' => 'lightblue',  'tasks' => [9 => 2, 13 => 3]],
    ['name' => 'Béla', 'color' => 'orange',     'tasks' => [11 => 1, 15 => 2]],
    ['name' => 'Cili', 'color' => 'lightgreen', 'tasks' => []],
];
$from = 9; $to = 17;

// összes ledolgozott óra: minden ember tasks tömbjének ÉRTÉKEIT összeadjuk
$totalHours = 0;
foreach ($data as $p) $totalHours += array_sum($p['tasks']);
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Órarend</title>
    <style> td, th { border: 1px solid #aaa; width: 60px; height: 24px; } </style>
</head>
<body>
<table>
    <tr>
        <th>Név</th>
        <?php for ($h = $from; $h < $to; $h++): ?>   <!-- 9:00 ... 16:00 -->
            <th><?= $h ?>:00</th>
        <?php endfor ?>
    </tr>
    <?php foreach ($data as $p): ?>
        <tr>
            <td><?= e($p['name']) ?></td>
            <?php foreach (merged_row($p['tasks'], $from, $to) as $cell): ?>
                <?php if ($cell['busy']): ?>
                    <td colspan="<?= $cell['span'] ?>" style="background-color: <?= e($p['color']) ?>"></td>
                <?php else: ?>
                    <td></td>
                <?php endif ?>
            <?php endforeach ?>
        </tr>
    <?php endforeach ?>
</table>
<p>Összesen: <?= $totalHours ?> óra</p>

<?php
/* ---- VARIÁNS (goblinok): oszlop = ember, sor = óra, cellába a tevékenység neve ----
 * Ha a tevékenységek listában vannak: [['startHour'=>2,'activityKey'=>'eat'], ...]
 * akkor előbb "kulcsoljuk" óra szerint, így cellánként könnyű lekérdezni:
 *     $byHour = array_column($goblin, null, 'startHour');   // startHour => rekord
 *     $act = $byHour[$hour] ?? null;
 * array_column($lista, null, 'mezo') → a mező lesz a KULCS, az érték a teljes rekord. Nagyon hasznos!
 */
?>
</body>
</html>
