<?php
/* =====================================================================
 *  MINTA: CHECKBOX-LISTA + MUNKAMENET  (2022-23 "Receptkövető")
 *  + "varázsló" több oldalon (2021-22 jav. "Újrahasznosítási kérdőív")
 * =====================================================================
 *   a) receptek linkként a részletező oldalra       → index.php?recipe=KULCS
 *   b) hűtő tartalma munkamenetben, kezdetben üres   → session_init('fridge', [])
 *   c) összetevők checkboxként; ha már a hűtőben van → checked + disabled
 *   d) elküldéskor CSAK az újonnan bejelölteket tesszük be
 *      (a disabled mezőt a böngésző NEM küldi el → magától teljesül!)
 *   e) "Elkészíthető!" ha minden hozzávaló megvan    → array_diff üres-e
 *   f) elkészítés: hozzávalók kivétele a hűtőből     → array_diff
 * ===================================================================== */
require_once __DIR__ . '/../../lib/session_helpers.php';

$recipes = [   // a ZH-ban recipes.json:  $recipes = json_decode(file_get_contents('recipes.json'), true);
    'beigli'  => ['name' => 'Bejgli',       'ingredients' => ['liszt', 'dió', 'cukor', 'tojás']],
    'halaszle'=> ['name' => 'Halászlé',     'ingredients' => ['ponty', 'hagyma', 'paprika']],
];

session_init('fridge', []);                       // a hűtő: sima lista, pl. ['liszt','dió']

// mindent tartalmaz-e a hűtő?  array_diff(A, B) = A elemei, amik NINCSENEK B-ben
function can_cook(array $recipe, array $fridge): bool {
    return count(array_diff($recipe['ingredients'], $fridge)) === 0;
}

// d) betétel a hűtőbe
if (isset($_POST['recipe'])) {
    $new = $_POST['ingredients'] ?? [];           // name="ingredients[]" → tömb (vagy nincs)
    $_SESSION['fridge'] = array_values(array_unique(array_merge($_SESSION['fridge'], $new)));
    redirect('index.php?recipe=' . urlencode($_POST['recipe']));
}
// f) elkészítés
if (isset($_GET['cook'], $recipes[$_GET['cook']]) && can_cook($recipes[$_GET['cook']], $_SESSION['fridge'])) {
    $_SESSION['fridge'] = array_values(array_diff($_SESSION['fridge'], $recipes[$_GET['cook']]['ingredients']));
    redirect('index.php');
}

$fridge = $_SESSION['fridge'];
$selected = $_GET['recipe'] ?? null;
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Receptek</title></head>
<body>
<h2>Receptek</h2>
<ul>
    <?php foreach ($recipes as $key => $r): ?>
        <li>
            <a href="index.php?recipe=<?= urlencode($key) ?>"><?= htmlspecialchars($r['name']) ?></a>
            <?php if (can_cook($r, $fridge)): ?>
                <b>Elkészíthető!</b> <a href="index.php?cook=<?= urlencode($key) ?>">Elkészítem</a>
            <?php endif ?>
        </li>
    <?php endforeach ?>
</ul>

<h2>Hűtő</h2>
<p><?= $fridge ? htmlspecialchars(implode(', ', $fridge)) : 'üres' ?></p>

<?php if ($selected !== null && isset($recipes[$selected])): ?>
    <h2><?= htmlspecialchars($recipes[$selected]['name']) ?></h2>
    <form method="post">
        <input type="hidden" name="recipe" value="<?= htmlspecialchars($selected) ?>">
        <?php foreach ($recipes[$selected]['ingredients'] as $ing): ?>
            <?php $inFridge = in_array($ing, $fridge); ?>
            <label>
                <input type="checkbox" name="ingredients[]" value="<?= htmlspecialchars($ing) ?>"
                       <?= $inFridge ? 'checked disabled' : '' ?>>
                <?= htmlspecialchars($ing) ?>
            </label><br>
        <?php endforeach ?>
        <button>Hűtőbe</button>
    </form>
<?php endif ?>

<?php
/* ---- VARÁZSLÓ (több oldalas kérdőív) vázlat ----
 * $page = (int)($_GET['page'] ?? 1);                      // nincs paraméter → 1
 * if (isset($_POST['answer'])) $_SESSION['answers'][$page] = $_POST['answer'];
 * $answer = $_SESSION['answers'][$page] ?? '';            // visszaírás a mezőbe
 * Előző link: if ($page > 1)  → ?page=<?= $page-1 ?>
 * Következő:  if ($page < 5 && $answer !== '') → ?page=<?= $page+1 ?>
 * Utolsón:    if ($page == 5 && $answer !== '') → eval.php
 */
?>
</body>
</html>
