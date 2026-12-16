<?php
/* =====================================================================
 *  ARRAY HELPERS – "Kimenetgenerálás" (1. / 4. feladat) segédfüggvényei
 * =====================================================================
 *  Használat:   require_once __DIR__ . '/../lib/array_helpers.php';
 *
 *  Minden függvény működik:
 *    - asszociatív tömbök listájával:  [ ['name'=>'A', 'age'=>3], ... ]
 *    - objektumok listájával:          [ (object)['name'=>'A'], ... ]
 *  (A ZH-kban mindkettő előfordul – pl. finalists_array.php / finalists_object.php)
 * ===================================================================== */


/* ---------------------------------------------------------------------
 * e() – BIZTONSÁGOS KIÍRÁS
 * Felhasználótól jövő szöveget MINDIG ezzel írj ki (XSS ellen).
 *   <?= e($post['title']) ?>
 * ------------------------------------------------------------------- */
function e($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}


/* ---------------------------------------------------------------------
 * get() – mező lekérése tömbből VAGY objektumból
 *   get($rec, 'name')  ugyanaz, mint $rec['name']  vagy  $rec->name
 * ------------------------------------------------------------------- */
function get($rec, string $key, $default = null) {
    if (is_array($rec))  return $rec[$key] ?? $default;
    if (is_object($rec)) return $rec->$key ?? $default;
    return $default;
}


/* ---------------------------------------------------------------------
 * unique_values() – egy mező KÜLÖNBÖZŐ értékei, rendezve
 * Tipikus feladat: "a táblázat fejlécében a különböző típusok betűrendben"
 *   unique_values($shop, 'type')  →  ['Kókuszos', 'Marcipános', ...]
 * ------------------------------------------------------------------- */
function unique_values(array $list, string $key, bool $sort = true): array {
    $values = array_values(array_unique(array_column($list, $key)));
    if ($sort) sort($values);            // sort() → újraindexel, növekvő
    return $values;
}


/* ---------------------------------------------------------------------
 * sort_by() – rendezés egy mező szerint (helyben módosít!)
 *   sort_by($videos, 'title');          // ABC növekvő
 *   sort_by($nations, 'points', true);  // csökkenő
 *   <=>  "űrhajó operátor": számra és szövegre is jó (-1 / 0 / 1)
 *   Ha a kulcsokat MEG KELL tartani (pl. id => rekord): $keepKeys = true → uasort
 * ------------------------------------------------------------------- */
function sort_by(array &$list, string $key, bool $desc = false, bool $keepKeys = false): void {
    $cmp = function ($a, $b) use ($key, $desc) {
        $r = get($a, $key) <=> get($b, $key);
        return $desc ? -$r : $r;
    };
    $keepKeys ? uasort($list, $cmp) : usort($list, $cmp);
}


/* ---------------------------------------------------------------------
 * filter_by() / find_by() – kiválogatás / első találat
 *   filter_by($videos, 'year', 2024)   → minden 2024-es
 *   find_by($members, 'id', $_GET['id']) → egy rekord vagy null
 * ------------------------------------------------------------------- */
function filter_by(array $list, string $key, $value): array {
    return array_filter($list, fn($r) => get($r, $key) == $value);
}
function find_by(array $list, string $key, $value) {
    foreach ($list as $r) {
        if (get($r, $key) == $value) return $r;
    }
    return null;
}


/* ---------------------------------------------------------------------
 * group_by() – csoportosítás egy mező szerint
 *   group_by($logs, 'track')  →  [ 'track1' => [rek, rek], 'track2' => [...] ]
 *   Tipikus: "túraleírások szakaszonként", "ötletek családtagonként"
 * ------------------------------------------------------------------- */
function group_by(array $list, string $key): array {
    $groups = [];
    foreach ($list as $r) {
        $groups[get($r, $key)][] = $r;
    }
    return $groups;
}


/* ---------------------------------------------------------------------
 * count_by() – hányszor fordul elő egy-egy érték
 *   count_by($finalists, 'method') → ['big5'=>5, 'qualified'=>4, 'host'=>1]
 *   (= array_count_values(array_column(...)))
 * ------------------------------------------------------------------- */
function count_by(array $list, string $key): array {
    return array_count_values(array_column($list, $key));
}

/* count_where() – hány elem felel meg egy feltételnek
 *   count_where($videos, fn($v) => $v['views'] > 100)
 */
function count_where(array $list, callable $cond): int {
    return count(array_filter($list, $cond));
}


/* ---------------------------------------------------------------------
 * Összegzések egy mezőre: sum_by / avg_by / min_by / max_by
 *   avg_by($prices, 'price')  (üres listára 0-t ad, nem hibát)
 * ------------------------------------------------------------------- */
function sum_by(array $list, string $key) { return array_sum(array_column($list, $key)); }
function avg_by(array $list, string $key) {
    $col = array_column($list, $key);
    return count($col) ? array_sum($col) / count($col) : 0;
}
function min_by(array $list, string $key) { $c = array_column($list, $key); return $c ? min($c) : null; }
function max_by(array $list, string $key) { $c = array_column($list, $key); return $c ? max($c) : null; }


/* ---------------------------------------------------------------------
 * most_common() – a leggyakoribb érték egy sima tömbben
 *   most_common(['rain','snow','snow']) → 'snow'
 * ------------------------------------------------------------------- */
function most_common(array $values) {
    if (!$values) return null;
    $counts = array_count_values($values);
    arsort($counts);                    // érték szerint csökkenő, kulcsot megtartja
    return array_key_first($counts);
}


/* ---------------------------------------------------------------------
 * pivot() – "kereszttábla": sor × oszlop → érték
 *   $t = pivot($shop, 'brand', 'type', 'price');
 *   $t['Szerencsi']['Zselés'] → ár  (ha nincs: nincs ilyen kulcs → ?? '')
 * ------------------------------------------------------------------- */
function pivot(array $list, string $rowKey, string $colKey, string $valKey): array {
    $t = [];
    foreach ($list as $r) {
        $t[get($r, $rowKey)][get($r, $colKey)] = get($r, $valKey);
    }
    return $t;
}


/* ---------------------------------------------------------------------
 * class_by_threshold() – stílusosztály küszöbértékek alapján
 *   class_by_threshold($views, [100 => 'very-popular', 10 => 'slightly-popular'], 'partially-popular')
 *   A küszöböket CSÖKKENŐ sorrendben add meg! (>= vizsgálat)
 * ------------------------------------------------------------------- */
function class_by_threshold($value, array $thresholds, string $default = ''): string {
    foreach ($thresholds as $limit => $class) {
        if ($value >= $limit) return $class;
    }
    return $default;
}


/* ---------------------------------------------------------------------
 * map_range() – érték átvetítése egyik intervallumból a másikba
 *   map_range(36, 0, 72, 0, 100)  → 50   (százalék)
 *   map_range($x, $min, $max, 200, 0) → SVG y-koordináta (fordított!)
 * ------------------------------------------------------------------- */
function map_range($x, $inMin, $inMax, $outMin, $outMax) {
    if ($inMax == $inMin) return $outMin;          // 0-val osztás ellen
    return $outMin + ($x - $inMin) * ($outMax - $outMin) / ($inMax - $inMin);
}

/* hue() – HSL színskála: kicsi érték = zöld (120), nagy = piros (0)
 *   style="background: hsla(<?= hue($len, 0, $maxLen) ?>, 100%, 60%, 0.5)"
 *   $reverse = true → kicsi = piros, nagy = zöld
 */
function hue($x, $min, $max, bool $reverse = false): float {
    return $reverse ? map_range($x, $min, $max, 0, 120)
                    : map_range($x, $min, $max, 120, 0);
}


/* ---------------------------------------------------------------------
 * merged_row() – ÖSSZEVONT CELLÁK egy sorban (colspan), pl. órarend
 *   $tasks = [11 => 3, 15 => 1]   (11-től 3 órán át, 15-től 1 órán át)
 *   merged_row($tasks, 9, 17) →
 *     [ ['start'=>9,'span'=>1,'busy'=>false], ..., ['start'=>11,'span'=>3,'busy'=>true], ... ]
 *   Kiírás:
 *     foreach (merged_row(...) as $c):
 *        <td colspan="<?= $c['span'] ?>" <?= $c['busy'] ? 'style="background:red"' : '' ?>></td>
 * ------------------------------------------------------------------- */
function merged_row(array $tasks, int $from, int $to): array {
    $cells = [];
    $i = $from;
    while ($i < $to) {
        if (isset($tasks[$i])) {                       // itt kezdődik egy feladat
            $cells[] = ['start' => $i, 'span' => $tasks[$i], 'busy' => true];
            $i += $tasks[$i];
        } else {
            $cells[] = ['start' => $i, 'span' => 1, 'busy' => false];
            $i++;
        }
    }
    return $cells;
}


/* ---------------------------------------------------------------------
 * grid_cells() – 2D RÁCS rowspan + colspan-nel (pl. LEGO alaprajz)
 *   $pieces: [ ['row'=>0,'col'=>1,'width'=>2,'height'=>1,'color'=>'red'], ... ]
 *   A mezőneveket paraméterben adhatod meg, ha máshogy hívják őket.
 *   Visszaad: $grid[$row][$col] = 'empty' | 'covered' | <piece tömb>
 *     'empty'   → sima <td></td>
 *     'covered' → NE írj ki semmit (egy összevont cella takarja)
 *     piece     → <td rowspan=.. colspan=..> (bal felső sarok)
 * ------------------------------------------------------------------- */
function grid_cells(array $pieces, int $width, int $height,
                    string $r = 'row', string $c = 'col',
                    string $w = 'width', string $h = 'height'): array {
    $grid = array_fill(0, $height, array_fill(0, $width, 'empty'));
    foreach ($pieces as $p) {
        $pr = get($p, $r); $pc = get($p, $c);
        for ($y = $pr; $y < $pr + get($p, $h); $y++) {
            for ($x = $pc; $x < $pc + get($p, $w); $x++) {
                $grid[$y][$x] = 'covered';
            }
        }
        $grid[$pr][$pc] = $p;                          // bal felső sarok = maga a darab
    }
    return $grid;
}


/* ---------------------------------------------------------------------
 * attrs() – asszociatív tömbből HTML/SVG attribútumok
 *   attrs(['x'=>0, 'y'=>0, 'rx'=>10])  →  x="0" y="0" rx="10"
 *   <<?= $s['type'] ?> <?= attrs($s['params']) ?> />
 * ------------------------------------------------------------------- */
function attrs(array $params): string {
    $out = [];
    foreach ($params as $k => $v) $out[] = e($k) . '="' . e($v) . '"';
    return implode(' ', $out);
}
