# PHP ZH PUSKA – minden egy helyen

> Keresés tipp: Ctrl+F a **szekciócímekre** (pl. `## 5.`) vagy kulcsszóra (`colspan`, `checked`, `redirect`, `usort`).

---

## 0. A ZH felépítése (mire számíts)

| # | Típus | Pont | Mappa |
|---|---|---|---|
| 1 | **Kimenetgenerálás** – tömbből táblázat / kártyák | 8–10 | `1_kimenetgeneralas` |
| 2 | **Űrlap validálás** – hibák, állapottartás, success | 8–14 | `2_urlap_validacio` |
| 3 | **Adattárolás JSON-ben** – lista, új, részletek, módosítás, törlés | 8–14 | `3_adattarolas` |
| 4 | **Munkamenet** – kosár, számláló, mozgás, napló | 8 | `4_munkamenet` |
| (4) | **AJAX/fetch** – régebbi ZH-kban | 8 | `5_ajax_fetch` |

- 2024-25: közös évfolyam ZH, 3 JS + 3 PHP feladat (4: kimenet, 5: validáció, 6: JSON CRUD), minden feladat **ugyanazokkal az adatokkal**.
- **Automata tesztek** pontoznak (ExamAssistant, progenv) → az **id-k, class-ok, mezőnevek** pontosan egyezzenek a kiinduló kóddal!
- Minden feladat mappájában `TASKS.md`: a megoldott részfeladatoknál `[ ]` → `[x]`. A `README.md`-be név + Neptun, **különben 0 pont**.
- Részfeladatok sokszor függetlenek → ha elakadsz, ugorj! Az utolsó 10 perc csak a csomagolásé.

---

## 1. PHP alapok gyorsan

```php
<?php
$nev = "Anna";                 // változó: $ jel
$t = [1, 2, 3];                // indexelt tömb
$a = ['name' => 'Anna', 'age' => 20];   // asszociatív tömb
$o = (object)['name' => 'Anna'];       // objektum → $o->name
$t[] = 4;                      // hozzáfűzés a végére
echo "Szia $nev!";             // "..." -ben a változó behelyettesítődik, '...' -ben NEM
echo "Kor: {$a['age']}";       // tömbelem idézőjelben: kapcsos zárójellel
echo 'Összefűzés: ' . $nev;    // összefűzés: pont (.)
$x = $a['email'] ?? 'nincs';   // ?? = ha nem létezik / null → alapérték
$y = $ok ? 'igen' : 'nem';     // ternary
```

**HTML-be ágyazás (alternatív szintaxis – ZH-ban ezt használd):**

```php
<?php foreach ($items as $i => $item): ?>
    <li class="<?= $item['done'] ? 'done' : '' ?>"><?= htmlspecialchars($item['name']) ?></li>
<?php endforeach ?>

<?php if ($success): ?>
    <div id="success">OK</div>
<?php elseif (count($errors) > 0): ?>
    <div id="errors">...</div>
<?php endif ?>

<?php for ($i = 1; $i <= 10; $i++): ?> <td><?= $i ?></td> <?php endfor ?>
```

`<?= $x ?>` = `<?php echo $x; ?>`

**Fájl betöltése:** `require_once 'data.php';` (a benne lévő változók elérhetők)

**Függvény:**
```php
function avg(array $t): float { return count($t) ? array_sum($t) / count($t) : 0; }
$f = fn($x) => $x * 2;                          // arrow function (kívülről látja a változókat)
$g = function ($x) use ($limit) { return $x > $limit; };   // sima névtelen: use kell!
```

**Hibakeresés:** `var_dump($x);` / `echo '<pre>'; print_r($x); echo '</pre>';`

---

## 2. Tömbfüggvények (a legfontosabb rész!)

| Mit akarsz | Függvény | Példa |
|---|---|---|
| egy mező minden értéke | `array_column` | `array_column($list, 'price')` |
| mező szerint kulcsolva | `array_column(…, null, 'id')` | `id => teljes rekord` |
| különböző értékek | `array_unique` | `array_unique(array_column($l, 'type'))` |
| szűrés | `array_filter` | `array_filter($l, fn($x) => $x['age'] > 18)` |
| átalakítás | `array_map` | `array_map(fn($x) => $x['name'], $l)` |
| összeg / darab | `array_sum`, `count` | `array_sum($t) / count($t)` |
| min / max | `min`, `max` | `max(array_column($l, 'views'))` |
| előfordulások száma | `array_count_values` | `['a'=>2, 'b'=>1]` |
| benne van-e | `in_array($v, $t)` | `in_array('HUN', $codes)` |
| kulcs létezik-e | `isset($t[$k])` / `array_key_exists` | |
| hol van (index) | `array_search($v, $t)` | `false` ha nincs (!== false-szal!) |
| kulcsok / értékek | `array_keys`, `array_values` | |
| különbség (A-ban, de B-ben nem) | `array_diff($a, $b)` | „minden hozzávaló megvan?” → üres-e |
| közös elemek | `array_intersect` | |
| összefűzés | `array_merge($a, $b)` | |
| szövegből tömb / tömbből szöveg | `explode(',', $s)` / `implode(', ', $t)` | |
| kitöltés | `array_fill_keys($keys, 0)` | `['HUN'=>0, ...]` |
| tartomány | `range(1, 31)` | |
| első / utolsó elem | `reset($t)` / `end($t)`, `array_key_first/last` | |
| részlet | `array_slice($t, 0, 3)` | első 3 |

**Rendezés:**

| Függvény | Mi szerint | Kulcsok |
|---|---|---|
| `sort` / `rsort` | érték, növ./csökk. | elvesznek |
| `asort` / `arsort` | érték | **megmaradnak** |
| `ksort` / `krsort` | kulcs | megmaradnak |
| `usort($t, fn)` | saját összehasonlítás | elvesznek |
| `uasort($t, fn)` | saját összehasonlítás | **megmaradnak** |

```php
usort($l, fn($a, $b) => strcmp($a['title'], $b['title']));   // ABC növekvő
usort($l, fn($a, $b) => $b['points'] <=> $a['points']);       // szám csökkenő
usort($l, fn($a, $b) => [$a['year'], $a['name']] <=> [$b['year'], $b['name']]); // több szempont
$order = ['ok' => 0, 'new' => 1, 'discarded' => 2];           // egyedi sorrend
usort($l, fn($a, $b) => $order[$a['status']] <=> $order[$b['status']]);
```

**Általános segédfüggvények:** `lib/array_helpers.php` → `unique_values`, `sort_by`, `filter_by`, `find_by`, `group_by`, `count_by`, `count_where`, `sum_by`, `avg_by`, `min_by`, `max_by`, `most_common`, `pivot`, `class_by_threshold`, `map_range`, `hue`, `merged_row`, `grid_cells`, `attrs`.

---

## 3. Szövegkezelés

| Mit | Függvény |
|---|---|
| hossz (ékezettel jól) | `mb_strlen($s)` |
| szóközök le a végekről | `trim($s)` |
| tartalmaz / kezdődik / végződik | `str_contains`, `str_starts_with`, `str_ends_with` |
| pozíció (kis-nagybetű függetlenül) | `stripos($s, $x) !== false` |
| részszöveg | `substr($s, 0, 6)` |
| előfordulás száma | `substr_count($s, '-')` |
| csere | `str_replace(',', '.', $s)` |
| kis/nagybetű | `mb_strtolower`, `mb_strtoupper` |
| szavak | `explode(' ', $s)`, `preg_split('/\s+/', trim($s))` |
| utolsó szó | `$p = explode(' ', $s); end($p)` |
| kerekítés / formázás | `round($x, 2)`, `number_format($x, 2, ',', ' ')` |
| egész osztás / maradék | `intdiv($a, $b)`, `$a % $b` |
| HTML-biztos kiírás | `htmlspecialchars($s)` |
| sortörés → `<br>` | `nl2br(htmlspecialchars($s))` |

**Regex (`preg_match($minta, $s) === 1`)** – mindig `^…$` a teljes egyezéshez:

```
/^\d{4}-\d{4}-\d{4}-\d{4}$/    kártyaszám XXXX-XXXX-XXXX-XXXX
/^\d{4}$/                      4 számjegy (irányítószám)
/^\d{3}$/                      CVV
/^[0-9a-f]+$/                  hexadecimális
/^[a-z0-9]+$/                  angol kisbetű + szám
/^(\d):(\d\d)$/                X:XX idő → $m[1], $m[2]  (preg_match($r, $s, $m))
/^[A-Za-z0-9_-]+$/             YouTube-id jellegű
/\d/                           tartalmaz számjegyet
```

---

## 4. Számok, dátumok

```php
filter_var($v, FILTER_VALIDATE_INT) !== false     // egész szám-e ("0" is jó!)
filter_var($v, FILTER_VALIDATE_FLOAT) !== false   // szám-e
is_numeric($v)                                    // szám-e (tört is)
(int)$v, (float)$v, intval($v)                    // átalakítás

date('Y-m-d H:i:s')            // most: 2024-12-15 08:05:09
date('Y.m.d. G:i:s')           // 2024.12.15. 8:05:09
time()                         // most, másodpercben
strtotime('2024-05-01')        // szövegből időbélyeg
strtotime('+1 month', $t)      // +1 hónap
date('Y.m.d', strtotime($d . ' +10 years'))   // lejárat
$d1 = new DateTime($a); $d2 = new DateTime($b);
$evek = $d1->diff($d2)->y;     // két dátum közti teljes évek (életkor)
```

---

## 5. Űrlap validálás (2. feladat)

**Váz:**
```php
$errors = [];
$src = $_POST;                                   // vagy $_GET
if (count($src) > 0) {                           // csak elküldés után!
    $name = trim($src['name'] ?? '');
    if ($name === '')                       $errors['name'] = 'A név kötelező!';
    elseif (count(explode(' ', $name)) < 2) $errors['name'] = 'Legalább két szó!';

    $age = trim($src['age'] ?? '');
    if ($age === '')                                        $errors['age'] = 'Kötelező!';
    elseif (filter_var($age, FILTER_VALIDATE_INT) === false) $errors['age'] = 'Egész szám legyen!';
    elseif ((int)$age < 0)                                  $errors['age'] = 'Nem lehet negatív!';

    if (!in_array($src['colour'] ?? '', ['red', 'blue'], true)) $errors['colour'] = 'Ismeretlen szín!';
    if (!isset($src['accept']))  $errors['accept'] = 'Kötelező bejelölni!';   // checkbox
}
$success = count($src) > 0 && count($errors) === 0;
```

**Állapottartás:**
```php
<input name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
<textarea name="desc"><?= htmlspecialchars($_POST['desc'] ?? '') ?></textarea>
<option value="HUN" <?= ($_POST['nation'] ?? '') === 'HUN' ? 'selected' : '' ?>>Hungary</option>
<input type="radio" name="c" value="yes" <?= ($_POST['c'] ?? '') === 'yes' ? 'checked' : '' ?>>
<input type="checkbox" name="ready" <?= isset($_POST['ready']) ? 'checked' : '' ?>>
<input type="checkbox" name="f[]" value="Anna" <?= in_array('Anna', $_POST['f'] ?? []) ? 'checked' : '' ?>>
```

**Hiba a mező mellett:**
```php
<?php if (isset($errors['name'])): ?><span style="color:red"><?= $errors['name'] ?></span><?php endif ?>
```

**Hibalista + success:**
```php
<?php if ($errors): ?><div id="errors"><ul>
    <?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach ?>
</ul></div><?php endif ?>
<?php if ($success): ?><div id="success">Siker!</div><?php endif ?>
```

Kész függvények: `lib/validate.php` → `input`, `is_submitted`, `word_count`, `min_len`, `exact_len`, `is_int_str`, `is_num_str`, `in_range`, `in_list`, `matches`, `is_email`, `is_url`, `is_date`, `last_word`, `old`, `checked`, `selected`, `err`.

---

## 6. Fájl (JSON) – 3. feladat

```php
$data = json_decode(file_get_contents('data.json'), true);        // olvasás → tömb
file_put_contents('data.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); // írás

$id = uniqid();  $data[$id] = ['id' => $id, 'name' => 'X', 'done' => false];   // új
$data[$id]['done'] = true;                                                     // módosítás
unset($data[$id]);                                                             // törlés

header('Location: index.php'); exit();      // mentés után MINDIG
```

Kész függvények: `lib/json_store.php` → `load_json`, `save_json`, `add_record`, `find_record`, `update_record`, `delete_record`, `redirect`.
Storage osztály: `lib/storage.php` → `add`, `findAll`, `findById`, `findOne`, `findMany`, `update`, `delete`, `deleteMany`.

**Link id-val** → `<a href="details.php?id=<?= $id ?>">` → `$_GET['id']`
**Rejtett mező** → `<input type="hidden" name="id" value="<?= $id ?>">`
**Melyik gomb?** → `<button name="complete">` → `isset($_POST['complete'])`
**Szöveges fájlba írás** → `file_put_contents('stat.txt', "75%");`

---

## 7. Munkamenet – 4. feladat

```php
session_start();                              // legelső sor!
if (!isset($_SESSION['x'])) $_SESSION['x'] = 0;    // vagy: $_SESSION['x'] ??= 0;
$_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
unset($_SESSION['cart'][$id]);
$_SESSION['log'][] = ['from' => $a, 'to' => $b, 'time' => date('H:i:s')];
session_destroy();  // teljes törlés
```

`lib/session_helpers.php` → `session_init`, `session_reset_all`, `flash`.

---

## 8. AJAX / fetch

```js
const fd = new FormData(); fd.append('x', 5);
const resp = await fetch('api.php', { method: 'POST', body: fd });
const data = await resp.json();
document.querySelector('#out').innerText = data.result;
```
```php
header('Content-Type: application/json');
http_response_code(400);                           // ha hiba státuszkód kell
echo json_encode(['result' => 42]);
```

---

## 9. Kimenet trükkök (1. feladat)

```php
// összevont cellák egy sorban (colspan) – órarend
$i = 9; while ($i < 17) { if (isset($t[$i])) { /* <td colspan=$t[$i]> */ $i += $t[$i]; } else { /* <td> */ $i++; } }

// HSL színskála: 0% → zöld (120), 100% → piros (0)
$hue = 120 - ($value / $max) * 120;      style="background: hsla(<?= $hue ?>, 100%, 60%, 0.5)"
// min..max skála: ($v - $min) / ($max - $min)

// SVG
<svg width="200" height="200"><circle cx="50" cy="50" r="20" /><rect x="0" y="0" width="10" height="10" />
<line x1="0" y1="0" x2="50" y2="50" stroke="red" /><polyline points="0,0 10,20 30,5" fill="none" stroke="blue" /></svg>
// érték → y koordináta (fordított tengely):  y = 200 - ($x - $min) / ($max - $min) * 200

// százalékos szélességű div
<div class="scale" style="width: <?= $percent ?>%"></div>

// link új lapon
<a href="..." target="_blank">

// csak ha van kép
<?php if (!empty($item['image_url'])): ?><img src="<?= $item['image_url'] ?>"><?php endif ?>
```

---

## 10. Gyakori hibák – ellenőrzőlista leadás előtt

- [ ] `README.md` kitöltve (név, Neptun), `TASKS.md`-kben `[x]`
- [ ] Az id-k / class-ok / mezőnevek pontosan a kiinduló kódéi?
- [ ] Beégetett minta HTML elemek törölve?
- [ ] Első betöltéskor nincs hibaüzenet és nincs success?
- [ ] Szöveg kiírása `htmlspecialchars`-szal?
- [ ] `header('Location: …')` után `exit()`, előtte nincs kimenet?
- [ ] `session_start()` minden session-ös fájl elején?
- [ ] JSON fájl létezik és írható?
- [ ] `foreach (… as &$x)` után `unset($x)`?
- [ ] `"0"` input nem dob „kötelező” hibát? (`=== ''`, nem `empty`)
- [ ] Zip a megfelelő szerkezettel, feltöltve?
