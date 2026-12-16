<?php
/* =====================================================================
 *  api.php – a fetch ide küld. NEM HTML-t, hanem JSON-t ad vissza.
 * ===================================================================== */
session_start();
header('Content-Type: application/json; charset=utf-8');   // jelezzük: JSON jön

$_SESSION['counts'] ??= ['terrace' => 0, 'inside' => 0];
$_SESSION['log']    ??= [];

$place = $_POST['place'] ?? '';
$delta = (int)($_POST['delta'] ?? 0);

// --- bemenet ellenőrzése (a szerver dönt!) ---
if (!isset($_SESSION['counts'][$place]) || !in_array($delta, [1, -1], true)) {
    http_response_code(400);                     // hibás kérés státuszkód
    echo json_encode(['success' => false, 'error' => 'Hibás kérés!']);
    exit();
}

$new = $_SESSION['counts'][$place] + $delta;
if ($new < 0) {
    // üzleti hiba: NEM módosítunk, NEM naplózunk, csak hibát küldünk
    echo json_encode(['success' => false, 'error' => 'A vendégek száma nem mehet 0 alá!']);
    exit();
}

// --- módosítás + napló ---
$_SESSION['counts'][$place] = $new;
$names = ['terrace' => 'terasz', 'inside' => 'beltér'];
$entry = [
    'time'    => date('H:i:s'),
    'event'   => $names[$place] . ($delta > 0 ? ' – érkezés' : ' – távozás'),
    'terrace' => $_SESSION['counts']['terrace'],
    'inside'  => $_SESSION['counts']['inside'],
];
$_SESSION['log'][] = $entry;

echo json_encode([
    'success' => true,
    'counts'  => $_SESSION['counts'],
    'log'     => $entry,
], JSON_UNESCAPED_UNICODE);

/* ---- Hasznos variánsok ----
 * Pénznem aritmetika (1 arany = 12 ezüst): számolj MINDENT a legkisebb egységben!
 *   $total = $g * 12 + $s;          // ezüstben
 *   $g = intdiv($total, 12); $s = $total % 12;
 *
 * Bináris szám építése: $_SESSION['bin'] = $digit . $_SESSION['bin'];   bindec($_SESSION['bin'])
 *
 * Dátumkitalálós (300-as kód + JSON hiba):
 *   http_response_code(300); echo json_encode(['error' => 'Invalid input format']);
 *   random dátum: date('Y-m-d', mt_rand(strtotime('2000-01-01'), strtotime('2020-12-31')))
 */
