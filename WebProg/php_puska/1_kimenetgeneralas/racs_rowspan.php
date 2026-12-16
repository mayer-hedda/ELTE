<?php
/* =====================================================================
 *  MINTA: 2D RÁCS, ÖSSZEVONÁS rowspan + colspan  (2020-21 / 2021-22 "LEGO alaprajz")
 * =====================================================================
 *  A ZH tippje: 3 eset van minden cellánál:
 *   1) nem esik rá darab              → <td></td>
 *   2) darab esik rá, de NEM bal felső → SEMMIT nem írunk ki (a rowspan/colspan lefedi)
 *   3) a darab bal felső sarka         → <td rowspan=H colspan=W style=...>
 *  A grid_cells() függvény (lib) előre kiszámolja, melyik cella melyik eset.
 * ===================================================================== */
require_once __DIR__ . '/../lib/array_helpers.php';

$plan = [
    'width'  => 6,
    'height' => 4,
    'pieces' => [
        ['left-corner-row' => 0, 'left-corner-col' => 0, 'width' => 2, 'height' => 1, 'color' => 'red'],
        ['left-corner-row' => 1, 'left-corner-col' => 3, 'width' => 2, 'height' => 3, 'color' => 'blue'],
        ['left-corner-row' => 2, 'left-corner-col' => 0, 'width' => 1, 'height' => 2, 'color' => 'green'],
    ],
];

// a mezőnevek eltérnek az alapértelmezettől → paraméterben megadjuk őket
$grid = grid_cells($plan['pieces'], $plan['width'], $plan['height'],
                   'left-corner-row', 'left-corner-col', 'width', 'height');
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Rács</title>
    <style> table { border-collapse: collapse; } td { border: 1px dotted #ccc; width: 40px; height: 40px; } </style>
</head>
<body>
<table>
    <?php for ($r = 0; $r < $plan['height']; $r++): ?>
        <tr>
            <?php for ($c = 0; $c < $plan['width']; $c++): ?>
                <?php $cell = $grid[$r][$c]; ?>
                <?php if ($cell === 'empty'): ?>
                    <td></td>
                <?php elseif ($cell === 'covered'): ?>
                    <?php /* 2. eset: nem írunk ki semmit */ ?>
                <?php else: ?>
                    <td rowspan="<?= $cell['height'] ?>" colspan="<?= $cell['width'] ?>"
                        style="background-color: <?= e($cell['color']) ?>; border: 2px solid <?= e($cell['color']) ?>"></td>
                <?php endif ?>
            <?php endfor ?>
        </tr>
    <?php endfor ?>
</table>
<?php
/* Ha a ZH ad egy get_pieces_at($pieces, $row, $col) függvényt, ugyanez:
 *   $p = get_pieces_at($pieces, $r, $c);
 *   if ($p === null) → <td></td>
 *   elseif ($p['left-corner-row'] == $r && $p['left-corner-col'] == $c) → összevont td
 *   else → semmi
 */
?>
</body>
</html>
