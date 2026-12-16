<?php
/* =====================================================================
 *  MINTA: KOSÁR MUNKAMENETBEN  (2021-22 "Bevásárló kosár"; hasonló:
 *  "Pontozás" +1/-1/+8/-8, "Építőelemek", "Helyben fogyasztás" számlálók)
 * =====================================================================
 *   a) termékek listázása                        → foreach
 *   b) "Add to cart" link → add.php?id=1          → $_SESSION['cart'][id]++
 *   c) kosár listázása                            → foreach a $_SESSION['cart']-on
 *   d) ugyanaz a termék egyszer, darabszámmal     → kosár = [termékId => darab]  ← EZ A KULCS!
 *   e/f) +/- gomb → add.php?id=1&count=1 / -1
 *   g) 1 alá csökken → eltávolítás               → unset
 *   h) Delete → remove.php?id=1                   → unset
 * ===================================================================== */
require_once __DIR__ . '/../../lib/session_helpers.php';
require_once __DIR__ . '/products.php';

session_init('cart', []);              // csak ha még nincs! (nem minden betöltéskor ürítjük)
$cart = $_SESSION['cart'];             // [ termékId => darabszám ]

$total = 0;
foreach ($cart as $id => $qty) $total += $products[$id]['price'] * $qty;
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Kosár</title></head>
<body>
<h2>Products</h2>
<ul>
    <?php foreach ($products as $id => $p): ?>
        <li><?= htmlspecialchars($p['name']) ?> – <?= $p['price'] ?> Ft
            <a href="add.php?id=<?= $id ?>">Add to cart</a></li>
    <?php endforeach ?>
</ul>

<h2>Cart</h2>
<?php if (count($cart) === 0): ?>
    <p>A kosár üres.</p>
<?php else: ?>
    <ul>
        <?php foreach ($cart as $id => $qty): ?>
            <li>
                <?= htmlspecialchars($products[$id]['name']) ?> × <?= $qty ?>
                <a href="add.php?id=<?= $id ?>&count=1">+</a>
                <a href="add.php?id=<?= $id ?>&count=-1">-</a>
                <a href="remove.php?id=<?= $id ?>">Delete</a>
            </li>
        <?php endforeach ?>
    </ul>
    <p>Összesen: <?= $total ?> Ft</p>
<?php endif ?>
</body>
</html>
