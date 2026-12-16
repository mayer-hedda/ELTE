<?php
/* add.php?id=1            → +1 db
 * add.php?id=1&count=-1   → -1 db, ha 1 alá megy → törlés
 * Nincs HTML: módosít, majd visszairányít.
 */
require_once __DIR__ . '/../../lib/session_helpers.php';
require_once __DIR__ . '/products.php';

session_init('cart', []);

$id    = (int)($_GET['id'] ?? 0);
$count = (int)($_GET['count'] ?? 1);

if (isset($products[$id])) {                         // csak létező termék!
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $count;
    if ($_SESSION['cart'][$id] < 1) {
        unset($_SESSION['cart'][$id]);               // g) 1 alá → kivesszük
    }
}

/* KORLÁTOS SZÁMLÁLÓ variáns (pl. pontszám 0..8, hibaüzenettel):
 *   $new = $_SESSION['points'][$task] + $delta;
 *   if ($new < 0)      $_SESSION['error'] = 'A pontszám nem mehet 0 alá!';
 *   elseif ($new > 8)  $_SESSION['error'] = 'A pontszám nem mehet 8 fölé!';
 *   else               $_SESSION['points'][$task] = $new;
 */

redirect('index.php');
