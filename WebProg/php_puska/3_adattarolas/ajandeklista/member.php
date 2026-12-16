<?php
/* =====================================================================
 *  member.php – RÉSZLETEZŐ OLDAL + több űrlap egy oldalon
 * =====================================================================
 *   c) a kiválasztott családtag neve a fejlécben         → $_GET['id'] → find
 *   d) "New idea" űrlap → új ötlet alapértékekkel        → active=true, ready=false, comments=[]
 *   e) ötletek listázása, bennük a megjegyzések          → filter + foreach a foreach-ben
 *   f) megjegyzés hozzáadása (rejtett mezőben az ötlet id) → <input type="hidden">
 *   g) "Complete" / "Hide" gomb → állapot módosítás       → a gomb NEVE mondja meg, melyik
 *   +) rendezés státusz szerint (ok → new → discarded)
 *
 *  TÖBB ŰRLAP UGYANARRA AZ OLDALRA: mindegyikben más a gomb name-je
 *  (vagy egy rejtett "action" mező), így a PHP tudja, melyiket küldték.
 * ===================================================================== */
require_once __DIR__ . '/../../lib/json_store.php';

const MEMBERS = __DIR__ . '/members.json';
const IDEAS   = __DIR__ . '/ideas.json';

$id = $_GET['id'] ?? '';
$member = find_record(MEMBERS, $id);
if ($member === null) redirect('index.php');      // nem létező id → vissza

$self = 'member.php?id=' . urlencode($id);        // ide irányítunk vissza mentés után

// ---- ŰRLAPOK FELDOLGOZÁSA ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // d) új ötlet
    if (isset($_POST['new-idea']) && trim($_POST['idea'] ?? '') !== '') {
        add_record(IDEAS, [
            'member'   => $id,              // idegen kulcs: kihez tartozik
            'name'     => trim($_POST['idea']),
            'active'   => true,             // típushelyesen: bool, nem "true" string!
            'ready'    => false,
            'comments' => [],
        ]);
    }

    $ideaId = $_POST['idea-id'] ?? '';      // a rejtett mezőből

    // f) új megjegyzés az adott ötlethez
    if (isset($_POST['new-comment']) && $ideaId !== '') {
        $idea = find_record(IDEAS, $ideaId);
        if ($idea) {
            $idea['comments'][] = trim($_POST['comment'] ?? '');   // [] = hozzáfűzés a tömb végére
            update_record(IDEAS, $ideaId, ['comments' => $idea['comments']]);
        }
    }

    // g) állapotváltó gombok
    if (isset($_POST['complete'])) update_record(IDEAS, $ideaId, ['ready'  => true]);
    if (isset($_POST['hide']))     update_record(IDEAS, $ideaId, ['active' => false]);

    redirect($self);
}

// ---- BEOLVASÁS / SZŰRÉS ----
$ideas = array_filter(load_json(IDEAS), fn($i) => $i['member'] === $id && $i['active']);

// rendezés: kész elemek előre (true > false). Kulcsok kellenek → uasort
uasort($ideas, fn($a, $b) => $b['ready'] <=> $a['ready']);
/* 3 állapotú rendezés (ok → new → discarded) "sorrend-tömbbel":
 *   $order = ['ok' => 0, 'new' => 1, 'discarded' => 2];
 *   uasort($ideas, fn($a, $b) => $order[$a['status']] <=> $order[$b['status']]);
 */
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title><?= htmlspecialchars($member['name']) ?></title></head>
<body>
<h1><?= htmlspecialchars($member['name']) ?></h1>
<a href="index.php">← Vissza</a>

<h2>New idea</h2>
<form action="" method="post">
    <input name="idea">
    <button type="submit" name="new-idea">Add</button>
</form>

<ul>
    <?php foreach ($ideas as $ideaId => $idea): ?>
        <li>
            <?= htmlspecialchars($idea['name']) ?> <?= $idea['ready'] ? '✔' : '' ?>
            <ul>
                <?php foreach ($idea['comments'] as $c): ?>
                    <li><?= htmlspecialchars($c) ?></li>
                <?php endforeach ?>
            </ul>
            <form action="" method="post">
                <!-- rejtett mező: melyik ötlethez tartozik az űrlap -->
                <input type="hidden" name="idea-id" value="<?= htmlspecialchars($ideaId) ?>">
                <input name="comment">
                <button type="submit" name="new-comment">Comment</button>
                <button type="submit" name="complete">Complete</button>
                <button type="submit" name="hide">Hide</button>
            </form>
        </li>
    <?php endforeach ?>
</ul>
</body>
</html>
